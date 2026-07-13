<?php
/**
 * Server-side polling when modal is closed. Schedules a single event to poll etryon until task completes, then updates local row and downloads image.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Custom etryon_generations table; cron-side updates only.
class Etryon_Background_Poll {

	private static $instance = null;

	/** @var array<string, true> */
	private static $poll_queue = array();

	const ACTION = 'etryon_background_poll';
	const ACTION_DOWNLOAD = 'etryon_download_result';

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( self::ACTION, array( __CLASS__, 'poll_once' ) );
		add_action( self::ACTION_DOWNLOAD, array( __CLASS__, 'download_result_once' ), 10, 2 );
	}

	/**
	 * Queue poll scheduling for shutdown so create_task responses are not delayed by wp-cron spawn.
	 */
	public static function schedule_poll( $task_id ) {
		$task_id = (string) $task_id;
		if ( '' === $task_id ) {
			return;
		}
		self::$poll_queue[ $task_id ] = true;
		if ( ! has_action( 'shutdown', array( __CLASS__, 'flush_poll_schedule' ) ) ) {
			add_action( 'shutdown', array( __CLASS__, 'flush_poll_schedule' ), 9999 );
		}
	}

	/**
	 * Flush queued poll schedules after the main request handler finishes.
	 */
	public static function flush_poll_schedule() {
		if ( empty( self::$poll_queue ) ) {
			return;
		}
		$interval = (int) get_option( 'etryon_poll_interval_ms', 800 );
		$interval = max( 500, $interval );
		$delay    = max( 1, (int) round( $interval / 1000 ) );
		foreach ( array_keys( self::$poll_queue ) as $task_id ) {
			wp_schedule_single_event( time() + $delay, self::ACTION, array( $task_id ) );
		}
		self::$poll_queue = array();
	}

	/**
	 * Poll etryon once; if pending, reschedule; if success, download image and update row.
	 */
	public static function poll_once( $task_id ) {
		if ( ! $task_id ) {
			return;
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row   = $wpdb->get_row( $wpdb->prepare( 'SELECT id, status FROM %i WHERE task_id = %s', $table, $task_id ), ARRAY_A );
		if ( ! $row ) {
			return;
		}
		if ( $row['status'] !== 'pending' ) {
			return;
		}
		$api   = new Etryon_Api();
		$res   = $api->get_task_status( $task_id );
		$status = isset( $res['status'] ) ? $res['status'] : 'pending';
		$max_count = (int) get_option( 'etryon_poll_max_count', 180 );
		$count_key = 'etryon_poll_count_' . $task_id;
		$count     = (int) get_transient( $count_key );
		if ( $status === 'pending' ) {
			$count++;
			if ( $count >= $max_count ) {
				$wpdb->update( $table, array( 'status' => 'failed', 'error_message' => __( 'Timeout', 'etryon-virtual-try-on' ), 'completed_at' => current_time( 'mysql' ) ), array( 'task_id' => $task_id ) );
				delete_transient( $count_key );
				return;
			}
			set_transient( $count_key, $count, 600 );
			self::schedule_poll( $task_id );
			return;
		}
		delete_transient( $count_key );
		self::apply_terminal_status( $task_id, $res );
	}

	/**
	 * Persist succeeded/failed status from an API poll response (no reschedule).
	 *
	 * @param string               $task_id Task id.
	 * @param array<string, mixed> $res     API task status payload.
	 */
	public static function mark_succeeded_with_preview( $task_id, $remote_url, $schedule_local_download = true, $generation_seconds = null ) {
		if ( ! $task_id || ! $remote_url ) {
			return;
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$retention  = get_option( 'etryon_generated_retention_days', '7' );
		$expires_at = null;
		if ( $retention !== '-1' && is_numeric( $retention ) && (int) $retention > 0 ) {
			$expires_at = gmdate( 'Y-m-d H:i:s', strtotime( '+' . (int) $retention . ' days' ) );
		}
		$update = array(
			'status'           => 'succeeded',
			'result_image_url' => $remote_url,
			'completed_at'     => current_time( 'mysql' ),
			'expires_at'       => $expires_at,
		);
		if ( null !== $generation_seconds ) {
			$update['generation_seconds'] = max( 0, (int) $generation_seconds );
		}
		$wpdb->update( $table, $update, array( 'task_id' => $task_id ) );
		if ( $schedule_local_download ) {
			self::schedule_local_download( $task_id, $remote_url );
		}
	}

	public static function schedule_local_download( $task_id, $remote_url ) {
		if ( ! $task_id || ! $remote_url ) {
			return;
		}
		if ( ! wp_next_scheduled( self::ACTION_DOWNLOAD, array( $task_id, $remote_url ) ) ) {
			wp_schedule_single_event( time(), self::ACTION_DOWNLOAD, array( $task_id, $remote_url ) );
		}
	}

	public static function download_result_once( $task_id, $remote_url ) {
		if ( ! $task_id || ! $remote_url ) {
			return;
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row   = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT result_image_path FROM %i WHERE task_id = %s LIMIT 1',
				$table,
				$task_id
			),
			ARRAY_A
		);
		if ( ! $row || ! empty( $row['result_image_path'] ) ) {
			return;
		}
		$res = array(
			'status'     => 'succeeded',
			'result_url' => $remote_url,
		);
		self::apply_terminal_status( $task_id, $res );
	}

	public static function sync_task_from_api_status( $task_id, $res ) {
		if ( ! $task_id || ! is_array( $res ) ) {
			return;
		}
		$status = isset( $res['status'] ) ? (string) $res['status'] : 'pending';
		if ( 'succeeded' === $status && ! empty( $res['result_url'] ) ) {
			$generation_seconds = array_key_exists( 'generation_seconds', $res ) ? $res['generation_seconds'] : null;
			self::mark_succeeded_with_preview( $task_id, (string) $res['result_url'], true, $generation_seconds );
			return;
		}
		if ( 'failed' === $status ) {
			global $wpdb;
			$table = Etryon_DB::table_generations();
			$row   = $wpdb->get_row( $wpdb->prepare( 'SELECT status FROM %i WHERE task_id = %s', $table, $task_id ), ARRAY_A );
			if ( ! $row || 'pending' !== $row['status'] ) {
				return;
			}
			self::apply_terminal_status( $task_id, $res );
		}
	}

	/**
	 * @param string               $task_id Task id.
	 * @param array<string, mixed> $res     API task status payload.
	 */
	private static function apply_terminal_status( $task_id, $res ) {
		global $wpdb;
		$table  = Etryon_DB::table_generations();
		$status = isset( $res['status'] ) ? (string) $res['status'] : 'pending';
		$generation_seconds = array_key_exists( 'generation_seconds', $res ) ? $res['generation_seconds'] : null;
		if ( 'succeeded' === $status && ! empty( $res['result_url'] ) ) {
			$remote_url = $res['result_url'];
			$success_update = array(
				'status'           => 'succeeded',
				'result_image_url' => $remote_url,
				'completed_at'     => current_time( 'mysql' ),
			);
			if ( null !== $generation_seconds ) {
				$success_update['generation_seconds'] = max( 0, (int) $generation_seconds );
			}
			$upload_dir = wp_upload_dir();
			$subdir     = 'etryon-virtual-try-on/' . gmdate( 'Y/m/d' );
			$dir        = $upload_dir['basedir'] . '/' . $subdir;
			if ( ! wp_mkdir_p( $dir ) ) {
				$wpdb->update( $table, $success_update, array( 'task_id' => $task_id ) );
				return;
			}
			$filename = $task_id . '_' . wp_generate_password( 6, false ) . '.jpg';
			$path     = $dir . '/' . $filename;
			$tmp      = download_url( $remote_url );
			if ( is_wp_error( $tmp ) ) {
				$wpdb->update( $table, $success_update, array( 'task_id' => $task_id ) );
				return;
			}
			copy( $tmp, $path );
			wp_delete_file( $tmp );
			$url = $upload_dir['baseurl'] . '/' . $subdir . '/' . $filename;
			$retention = get_option( 'etryon_generated_retention_days', '7' );
			$expires_at = null;
			if ( $retention !== '-1' && is_numeric( $retention ) && (int) $retention > 0 ) {
				$expires_at = gmdate( 'Y-m-d H:i:s', strtotime( '+' . (int) $retention . ' days' ) );
			}
			$success_update['result_image_path'] = $path;
			$success_update['result_image_url']  = $url;
			$success_update['expires_at']        = $expires_at;
			$wpdb->update( $table, $success_update, array( 'task_id' => $task_id ) );
			return;
		}
		if ( 'failed' === $status ) {
			$err = isset( $res['error_message'] ) ? $res['error_message'] : __( 'Generation failed', 'etryon-virtual-try-on' );
			$wpdb->update( $table, array( 'status' => 'failed', 'error_message' => $err, 'completed_at' => current_time( 'mysql' ) ), array( 'task_id' => $task_id ) );
		}
	}
}
// phpcs:enable WordPress.DB.DirectDatabaseQuery

<?php
/**
 * Cron: delete expired generated images and uploaded photos; clean DB rows.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery -- Custom etryon_* tables; daily cleanup job.
class Etryon_Cron {

	private static $instance = null;
	const HOOK = 'etryon_cleanup_expired';

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( self::HOOK, array( __CLASS__, 'run_cleanup' ) );
		add_action( 'wp', array( $this, 'maybe_schedule' ) );
	}

	public function maybe_schedule() {
		if ( wp_next_scheduled( self::HOOK ) ) {
			return;
		}
		wp_schedule_event( time(), 'daily', self::HOOK );
	}

	/**
	 * Delete files for expired generations and uploads; update or delete rows.
	 */
	public static function run_cleanup() {
		global $wpdb;
		$now = current_time( 'mysql' );
		$t_gen = Etryon_DB::table_generations();
		$rows = $wpdb->get_results( $wpdb->prepare( 'SELECT id, result_image_path FROM %i WHERE expires_at IS NOT NULL AND expires_at < %s', $t_gen, $now ), ARRAY_A );
		foreach ( $rows as $r ) {
			if ( ! empty( $r['result_image_path'] ) && file_exists( $r['result_image_path'] ) ) {
				wp_delete_file( $r['result_image_path'] );
			}
			$wpdb->update( $t_gen, array( 'result_image_path' => null, 'result_image_url' => null ), array( 'id' => $r['id'] ) );
		}
		$t_up = Etryon_DB::table_uploaded_photos();
		$up_rows = $wpdb->get_results( $wpdb->prepare( 'SELECT id, file_path FROM %i WHERE expires_at < %s', $t_up, $now ), ARRAY_A );
		foreach ( $up_rows as $r ) {
			if ( ! empty( $r['file_path'] ) && file_exists( $r['file_path'] ) ) {
				wp_delete_file( $r['file_path'] );
			}
			$wpdb->delete( $t_up, array( 'id' => $r['id'] ) );
		}
	}
}
// phpcs:enable WordPress.DB.DirectDatabaseQuery

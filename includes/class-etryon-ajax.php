<?php
/**
 * AJAX handlers: create task, poll status, history list, add to cart check, upload photo. All nonces and capability checks.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Ajax {

	// phpcs:disable WordPress.Security.NonceVerification, WordPress.DB.DirectDatabaseQuery -- Nonce in verify_nonce(); custom etryon_* tables.

	private static $instance = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'wp_ajax_etryon_create_task', array( $this, 'create_task' ) );
		add_action( 'wp_ajax_nopriv_etryon_create_task', array( $this, 'create_task' ) );
		add_action( 'wp_ajax_etryon_commit_task', array( $this, 'commit_task' ) );
		add_action( 'wp_ajax_nopriv_etryon_commit_task', array( $this, 'commit_task' ) );
		add_action( 'wp_ajax_etryon_task_status', array( $this, 'task_status' ) );
		add_action( 'wp_ajax_nopriv_etryon_task_status', array( $this, 'task_status' ) );
		add_action( 'wp_ajax_etryon_history', array( $this, 'history' ) );
		add_action( 'wp_ajax_nopriv_etryon_history', array( $this, 'history' ) );
		add_action( 'wp_ajax_etryon_recent_uploads', array( $this, 'recent_uploads' ) );
		add_action( 'wp_ajax_nopriv_etryon_recent_uploads', array( $this, 'recent_uploads' ) );
		add_action( 'wp_ajax_etryon_add_to_cart', array( $this, 'add_to_cart' ) );
		add_action( 'wp_ajax_nopriv_etryon_add_to_cart', array( $this, 'add_to_cart' ) );
		add_action( 'wp_ajax_etryon_upload_photo', array( $this, 'upload_photo' ) );
		add_action( 'wp_ajax_nopriv_etryon_upload_photo', array( $this, 'upload_photo' ) );
	}

	private function verify_nonce() {
		if ( ! check_ajax_referer( 'etryon_tryon', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid security token.', 'etryon-virtual-try-on' ) ) );
		}
	}

	private function should_hide_backend_error( $message ) {
		$msg = strtolower( trim( (string) $message ) );
		if ( '' === $msg ) {
			return false;
		}
		$signals = array(
			'dial tcp',
			'i/o timeout',
			'timeout',
			'failed to download',
			'get file base64 from url',
			'connection refused',
			'temporary failure',
			'no such host',
			'http',
			'https',
		);
		foreach ( $signals as $signal ) {
			if ( false !== strpos( $msg, $signal ) ) {
				return true;
			}
		}
		return false;
	}

	private function should_use_generic_tryon_failure_message( $message ) {
		$msg = strtolower( trim( (string) $message ) );
		if ( '' === $msg ) {
			return false;
		}
		$signals = array(
			'no images found',
			'unable to show the generated',
			'filtered out',
			'prohibited use policy',
			'generative ai',
			'safety filter',
			'content policy',
			'blocked by',
			'content moderation',
			'policy violation',
			'openai_error',
			'responsible ai',
		);
		foreach ( $signals as $signal ) {
			if ( false !== strpos( $msg, $signal ) ) {
				return true;
			}
		}
		return false;
	}

	private function to_public_error_message( $message, $fallback = '' ) {
		$raw = trim( (string) $message );
		if ( '' === $raw ) {
			return '' !== $fallback ? $fallback : __( 'Something went wrong. Please try again.', 'etryon-virtual-try-on' );
		}
		if ( $this->should_hide_backend_error( $raw ) ) {
			return __( 'Image processing timed out. Please try again in a moment.', 'etryon-virtual-try-on' );
		}
		if ( $this->should_use_generic_tryon_failure_message( $raw ) ) {
			return __( 'We could not create a try-on image. Please try a different photo or outfit.', 'etryon-virtual-try-on' );
		}
		return $raw;
	}

	/**
	 * Get or create session ID. Front-end may send session_id in POST/GET; otherwise we generate and caller should return it in response.
	 *
	 * @return string
	 */
	private function get_session_id() {
		$sid = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : ( isset( $_GET['session_id'] ) ? sanitize_text_field( wp_unslash( $_GET['session_id'] ) ) : '' );
		if ( $sid !== '' && strlen( $sid ) <= 64 ) {
			return $sid;
		}
		return 's_' . wp_generate_password( 24, false );
	}

	private function get_daily_limit_identity( $session_id ) {
		$user_id = get_current_user_id();
		if ( $user_id ) {
			return array( 'type' => 'user', 'value' => (string) (int) $user_id );
		}
		$sid = (string) $session_id;
		if ( $sid !== '' ) {
			return array( 'type' => 'session', 'value' => substr( $sid, 0, 64 ) );
		}
		return array( 'type' => 'session', 'value' => 'anon' );
	}

	private function get_daily_limit_value_for_identity( $identity_type ) {
		$enabled = (int) get_option( 'etryon_daily_limit_enabled', 0 );
		if ( 1 !== $enabled ) {
			return null;
		}
		$raw = 'user' === $identity_type ? (string) get_option( 'etryon_daily_limit_user', '' ) : (string) get_option( 'etryon_daily_limit_guest', '' );
		$raw = trim( $raw );
		if ( '' === $raw || ! is_numeric( $raw ) ) {
			return null;
		}
		$n = (int) $raw;
		if ( $n <= 0 ) {
			return null;
		}
		return $n;
	}

	private function increment_daily_usage_or_fail( $identity_type, $identity_value, $limit ) {
		if ( ! $limit || $limit <= 0 ) {
			return true;
		}
		global $wpdb;
		$table = Etryon_DB::table_daily_usage();
		$today = wp_date( 'Y-m-d' );
		$now   = current_time( 'mysql' );

		$wpdb->query(
			$wpdb->prepare(
				'INSERT INTO %i (usage_date, identity_type, identity_value, count, updated_at) VALUES (%s, %s, %s, 1, %s)
				ON DUPLICATE KEY UPDATE count = count + 1, updated_at = VALUES(updated_at)',
				$table,
				$today,
				$identity_type,
				$identity_value,
				$now
			)
		);
		$row = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT count FROM %i WHERE usage_date = %s AND identity_type = %s AND identity_value = %s LIMIT 1',
				$table,
				$today,
				$identity_type,
				$identity_value
			),
			ARRAY_A
		);
		$count = isset( $row['count'] ) ? (int) $row['count'] : 0;
		if ( $count > $limit ) {
			$wpdb->query(
				$wpdb->prepare(
					'UPDATE %i SET count = GREATEST(count - 1, 0), updated_at = %s WHERE usage_date = %s AND identity_type = %s AND identity_value = %s',
					$table,
					$now,
					$today,
					$identity_type,
					$identity_value
				)
			);
			return false;
		}
		return true;
	}

	/**
	 * Resolve garment image on disk (media library / uploads dir) for server-side upload.
	 *
	 * @param string $garment_url  Storefront garment URL.
	 * @param int    $product_id   Product ID.
	 * @param int    $variation_id Variation ID.
	 * @return array{ path: string, mime: string, filename: string }|null
	 */
	private function resolve_garment_file_for_upload( $garment_url, $product_id, $variation_id ) {
		$attachment_ids = array();

		if ( $variation_id > 0 ) {
			$variation = wc_get_product( $variation_id );
			if ( $variation && (int) $variation->get_parent_id() === (int) $product_id ) {
				$image_id = (int) $variation->get_image_id();
				if ( $image_id > 0 ) {
					$attachment_ids[] = $image_id;
				}
			}
		}

		if ( $product_id > 0 ) {
			$product = wc_get_product( $product_id );
			if ( $product ) {
				$image_id = (int) $product->get_image_id();
				if ( $image_id > 0 ) {
					$attachment_ids[] = $image_id;
				}
			}
		}

		if ( $garment_url ) {
			$from_url = (int) attachment_url_to_postid( $garment_url );
			if ( ! $from_url ) {
				$from_url = (int) $this->attachment_id_from_scaled_url( $garment_url );
			}
			if ( $from_url > 0 ) {
				$attachment_ids[] = $from_url;
			}
		}

		$attachment_ids = array_values( array_unique( array_filter( $attachment_ids ) ) );
		foreach ( $attachment_ids as $attachment_id ) {
			$resolved = $this->garment_file_from_attachment( $attachment_id );
			if ( $resolved ) {
				return $resolved;
			}
		}

		if ( $garment_url ) {
			$local_path = $this->local_path_from_upload_url( $garment_url );
			if ( $local_path ) {
				$filetype = wp_check_filetype( $local_path );
				$mime     = ! empty( $filetype['type'] ) ? (string) $filetype['type'] : 'image/jpeg';
				if ( $this->is_allowed_garment_mime( $mime ) ) {
					return array(
						'path'     => $local_path,
						'mime'     => $mime,
						'filename' => basename( $local_path ),
					);
				}
			}
		}

		return null;
	}

	/**
	 * @param int $attachment_id Attachment post ID.
	 * @return array{ path: string, mime: string, filename: string }|null
	 */
	private function garment_file_from_attachment( $attachment_id ) {
		$attachment_id = (int) $attachment_id;
		if ( $attachment_id <= 0 ) {
			return null;
		}
		$path = get_attached_file( $attachment_id );
		if ( ! $path || ! is_readable( $path ) || filesize( $path ) <= 0 ) {
			return null;
		}
		$mime = get_post_mime_type( $attachment_id );
		if ( ! $mime ) {
			$filetype = wp_check_filetype( $path );
			$mime     = ! empty( $filetype['type'] ) ? (string) $filetype['type'] : '';
		}
		if ( ! $this->is_allowed_garment_mime( $mime ) ) {
			return null;
		}
		return array(
			'path'     => $path,
			'mime'     => $mime,
			'filename' => basename( $path ),
		);
	}

	/**
	 * @param string $url Attachment or scaled image URL.
	 * @return int Attachment ID or 0.
	 */
	private function attachment_id_from_scaled_url( $url ) {
		$url = remove_query_arg( array( 'w', 'h', 'crop', 'ssl' ), (string) $url );
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( ! $path ) {
			return 0;
		}
		$filename = basename( $path );
		$filename = preg_replace( '/-\d+x\d+(?=\.[^.]+$)/', '', $filename );
		if ( ! $filename ) {
			return 0;
		}
		$upload_dir = wp_upload_dir();
		if ( empty( $upload_dir['baseurl'] ) ) {
			return 0;
		}
		$base_path = wp_parse_url( $upload_dir['baseurl'], PHP_URL_PATH );
		if ( ! $base_path || strpos( $path, $base_path ) !== 0 ) {
			$pos = strpos( $path, '/wp-content/uploads/' );
			if ( false === $pos ) {
				return 0;
			}
			$relative = substr( $path, $pos + strlen( '/wp-content/uploads/' ) );
		} else {
			$relative = ltrim( substr( $path, strlen( $base_path ) ), '/' );
		}
		$relative = preg_replace( '/-\d+x\d+(?=\.[^.]+$)/', '', $relative );
		$original_url = trailingslashit( $upload_dir['baseurl'] ) . $relative;
		return (int) attachment_url_to_postid( $original_url );
	}

	/**
	 * @param string $url Public uploads URL.
	 * @return string Local filesystem path or empty string.
	 */
	private function local_path_from_upload_url( $url ) {
		$url  = remove_query_arg( array( 'w', 'h', 'crop', 'ssl' ), (string) $url );
		$path = wp_parse_url( $url, PHP_URL_PATH );
		if ( ! $path ) {
			return '';
		}
		$upload_dir = wp_upload_dir();
		if ( empty( $upload_dir['basedir'] ) || empty( $upload_dir['baseurl'] ) ) {
			return '';
		}
		$base_path = wp_parse_url( $upload_dir['baseurl'], PHP_URL_PATH );
		if ( $base_path && strpos( $path, $base_path ) === 0 ) {
			$relative = ltrim( substr( $path, strlen( $base_path ) ), '/' );
		} else {
			$pos = strpos( $path, '/wp-content/uploads/' );
			if ( false === $pos ) {
				return '';
			}
			$relative = substr( $path, $pos + strlen( '/wp-content/uploads/' ) );
		}
		$relative   = preg_replace( '/-\d+x\d+(?=\.[^.]+$)/', '', $relative );
		$local_path = trailingslashit( $upload_dir['basedir'] ) . $relative;
		if ( is_readable( $local_path ) && filesize( $local_path ) > 0 ) {
			return $local_path;
		}
		return '';
	}

	/**
	 * @param string $mime MIME type.
	 * @return bool
	 */
	private function is_allowed_garment_mime( $mime ) {
		$mime = strtolower( trim( (string) $mime ) );
		$allowed = get_option( 'etryon_upload_allowed_types', 'jpg,jpeg,png,webp' );
		$allowed = array_map( 'trim', explode( ',', strtolower( (string) $allowed ) ) );
		$map     = array(
			'image/jpeg' => array( 'jpg', 'jpeg' ),
			'image/jpg'  => array( 'jpg', 'jpeg' ),
			'image/png'  => array( 'png' ),
			'image/webp' => array( 'webp' ),
		);
		if ( ! isset( $map[ $mime ] ) ) {
			return false;
		}
		foreach ( $map[ $mime ] as $ext ) {
			if ( in_array( $ext, $allowed, true ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Upload garment from local disk to Etryon storage; fall back to public URL only when local file is unavailable.
	 *
	 * @param string     $garment_url  Storefront garment URL.
	 * @param int        $product_id   Product ID.
	 * @param int        $variation_id Variation ID.
	 * @param Etryon_Api $api          API client.
	 * @return array{ url?: string, error?: string }
	 */
	private function prepare_garment_url_for_task( $garment_url, $product_id, $variation_id, $api ) {
		$file = $this->resolve_garment_file_for_upload( $garment_url, $product_id, $variation_id );
		if ( ! $file ) {
			return array( 'url' => $garment_url );
		}
		$upload = $api->upload_garment_file(
			$file['path'],
			$file['filename'],
			$file['mime'],
			$product_id,
			$variation_id
		);
		if ( ! empty( $upload['url'] ) ) {
			return array( 'url' => (string) $upload['url'] );
		}
		$error_msg = ! empty( $upload['error'] ) ? (string) $upload['error'] : __( 'Garment upload failed.', 'etryon-virtual-try-on' );
		return array( 'error' => $error_msg );
	}

	/**
	 * Create try-on task: validate input, call API, insert row, schedule background poll.
	 */
	public function create_task() {
		$this->verify_nonce();
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 240 );
		}
		$photo_url   = isset( $_POST['photo_url'] ) ? esc_url_raw( wp_unslash( $_POST['photo_url'] ) ) : '';
		$product_id  = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		$garment_url = isset( $_POST['garment_url'] ) ? esc_url_raw( wp_unslash( $_POST['garment_url'] ) ) : '';
		if ( ! $product_id || ! $garment_url || ! $photo_url ) {
			wp_send_json_error( array( 'message' => __( 'Missing required fields.', 'etryon-virtual-try-on' ) ) );
		}
		$api    = new Etryon_Api();
		$garment = $this->prepare_garment_url_for_task( $garment_url, $product_id, $variation_id, $api );
		if ( ! empty( $garment['error'] ) ) {
			wp_send_json_error( array( 'message' => $this->to_public_error_message( $garment['error'] ) ) );
		}
		$garment_url = isset( $garment['url'] ) ? (string) $garment['url'] : $garment_url;
		$session_id = $this->get_session_id();

		$background_keys = Etryon_Settings::get_instance()->get_background_keys_for_generation();
		if ( 1 === count( $background_keys ) ) {
			$background_choice = $background_keys[0];
		} else {
			$background_choice = $background_keys[ array_rand( $background_keys ) ];
		}
		$client_request_id = isset( $_POST['client_request_id'] ) ? sanitize_text_field( wp_unslash( $_POST['client_request_id'] ) ) : '';
		if ( ! $client_request_id || ! preg_match( '/^[a-f0-9-]{16,64}$/i', $client_request_id ) ) {
			$client_request_id = wp_generate_uuid4();
		}
		$result = $api->create_task( array(
			'user_photo_url'  => $photo_url,
			'garment_image_url' => $garment_url,
			'aspect_ratio'    => get_option( 'etryon_aspect_ratio', '1:1' ),
			'background'      => $background_choice,
			'beauty_enabled'  => ( (int) get_option( 'etryon_beauty_enabled', 0 ) ) ? true : false,
			'client_request_id' => $client_request_id,
			'defer_billing'     => true,
		) );
		if ( ! empty( $result['error'] ) ) {
			wp_send_json_error( array( 'message' => $this->to_public_error_message( $result['error'] ) ) );
		}
		$task_id = isset( $result['task_id'] ) ? $result['task_id'] : '';
		if ( ! $task_id ) {
			wp_send_json_error( array( 'message' => __( 'No task ID returned.', 'etryon-virtual-try-on' ) ) );
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$retention = get_option( 'etryon_generated_retention_days', '7' );
		$expires_at = null;
		if ( $retention !== '-1' && is_numeric( $retention ) && (int) $retention > 0 ) {
			$expires_at = gmdate( 'Y-m-d H:i:s', strtotime( '+' . (int) $retention . ' days' ) );
		}
		$existing_row_id = $wpdb->get_var(
			$wpdb->prepare(
				'SELECT id FROM %i WHERE task_id = %s LIMIT 1',
				$table,
				$task_id
			)
		);
		if ( ! $existing_row_id ) {
			$wpdb->insert(
				$table,
				array(
					'task_id'           => $task_id,
					'session_id'        => $session_id,
					'product_id'        => $product_id,
					'variation_id'      => $variation_id,
					'status'            => 'pending',
					'user_acknowledged' => 0,
					'created_at'        => current_time( 'mysql' ),
					'expires_at'        => $expires_at,
				)
			);
			$request_id = $wpdb->insert_id;
		} else {
			$request_id = (int) $existing_row_id;
		}
		wp_send_json_success(
			array(
				'task_id'           => $task_id,
				'request_id'        => $request_id,
				'session_id'        => $session_id,
				'client_request_id' => $client_request_id,
			)
		);
	}

	/**
	 * Mark a generation as user-confirmed (shown in history after success).
	 */
	public function commit_task() {
		$this->verify_nonce();
		$task_id = isset( $_POST['task_id'] ) ? sanitize_text_field( wp_unslash( $_POST['task_id'] ) ) : '';
		if ( ! $task_id ) {
			wp_send_json_error( array( 'message' => __( 'Missing task_id.', 'etryon-virtual-try-on' ) ) );
		}
		$client_request_id = isset( $_POST['client_request_id'] ) ? sanitize_text_field( wp_unslash( $_POST['client_request_id'] ) ) : '';
		$session_id = $this->get_session_id();

		$identity = $this->get_daily_limit_identity( $session_id );
		$limit    = $this->get_daily_limit_value_for_identity( $identity['type'] );
		if ( null !== $limit ) {
			$ok = $this->increment_daily_usage_or_fail( $identity['type'], $identity['value'], $limit );
			if ( ! $ok ) {
				$msg = __( 'Daily try-on limit reached. Please try again tomorrow.', 'etryon-virtual-try-on' );
				if ( 'session' === $identity['type'] ) {
					$user_limit = $this->get_daily_limit_value_for_identity( 'user' );
					if ( null !== $user_limit && $user_limit > $limit ) {
						$msg = __( 'Daily try-on limit reached. Please try again tomorrow, or log in to get more try-ons.', 'etryon-virtual-try-on' );
					}
				}
				wp_send_json_error(
					array(
						'code'       => 'daily_limit_reached',
						'message'    => $msg,
						'keep_photo' => 1,
					),
					429
				);
			}
		}

		if ( $client_request_id && preg_match( '/^[a-f0-9-]{16,64}$/i', $client_request_id ) ) {
			$api = new Etryon_Api();
			$bill = $api->confirm_billing( $client_request_id );
			if ( ! empty( $bill['error'] ) ) {
				if ( null !== $limit ) {
					global $wpdb;
					$usage_table = Etryon_DB::table_daily_usage();
					$today       = wp_date( 'Y-m-d' );
					$wpdb->query(
						$wpdb->prepare(
							'UPDATE %i SET count = GREATEST(count - 1, 0), updated_at = %s WHERE usage_date = %s AND identity_type = %s AND identity_value = %s',
							$usage_table,
							current_time( 'mysql' ),
							$today,
							$identity['type'],
							$identity['value']
						)
					);
				}
				wp_send_json_error(
					array(
						'message'    => $this->to_public_error_message( $bill['error'] ),
						'keep_photo' => 1,
					)
				);
			}
		}

		global $wpdb;
		$table = Etryon_DB::table_generations();
		$updated = $wpdb->update(
			$table,
			array( 'user_acknowledged' => 1 ),
			array(
				'task_id'            => $task_id,
				'session_id'         => $session_id,
				'user_acknowledged'  => 0,
			),
			array( '%d' ),
			array( '%s', '%s', '%d' )
		);
		if ( false === $updated ) {
			wp_send_json_error( array( 'message' => __( 'Task not found.', 'etryon-virtual-try-on' ) ) );
		}
		if ( 0 === $updated ) {
			$already = $wpdb->get_var(
				$wpdb->prepare(
					'SELECT id FROM %i WHERE task_id = %s AND session_id = %s AND user_acknowledged = 1 LIMIT 1',
					$table,
					$task_id,
					$session_id
				)
			);
			if ( ! $already ) {
				wp_send_json_error( array( 'message' => __( 'Task not found.', 'etryon-virtual-try-on' ) ) );
			}
		} else {
			Etryon_Background_Poll::schedule_poll( $task_id );
		}
		wp_send_json_success( array( 'task_id' => $task_id ) );
	}

	/**
	 * Get task status (from local table or etryon API).
	 */
	public function task_status() {
		$this->verify_nonce();
		$task_id = isset( $_GET['task_id'] ) ? sanitize_text_field( wp_unslash( $_GET['task_id'] ) ) : '';
		if ( ! $task_id ) {
			wp_send_json_error( array( 'message' => __( 'Missing task_id.', 'etryon-virtual-try-on' ) ) );
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row   = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT status, result_image_url, error_message, product_id, variation_id FROM %i WHERE task_id = %s',
				$table,
				$task_id
			),
			ARRAY_A
		);
		if ( $row && isset( $row['status'] ) && 'pending' !== $row['status'] ) {
			wp_send_json_success( array(
				'status'   => $row['status'],
				'result_url' => $row['result_image_url'],
				'error_message' => $this->to_public_error_message( $row['error_message'] ),
				'product_id' => (int) $row['product_id'],
				'variation_id' => (int) $row['variation_id'],
			) );
		}
		$api = new Etryon_Api();
		$res = $api->get_task_status( $task_id );
		$status = isset( $res['status'] ) ? (string) $res['status'] : 'pending';
		if ( $row && in_array( $status, array( 'succeeded', 'failed' ), true ) ) {
			Etryon_Background_Poll::sync_task_from_api_status( $task_id, $res );
			$row = $wpdb->get_row(
				$wpdb->prepare(
					'SELECT status, result_image_url, error_message, product_id, variation_id FROM %i WHERE task_id = %s',
					$table,
					$task_id
				),
				ARRAY_A
			);
			if ( $row && 'pending' !== $row['status'] ) {
				wp_send_json_success( array(
					'status'   => $row['status'],
					'result_url' => $row['result_image_url'],
					'error_message' => $this->to_public_error_message( $row['error_message'] ),
					'product_id' => (int) $row['product_id'],
					'variation_id' => (int) $row['variation_id'],
				) );
			}
		}
		wp_send_json_success( array(
			'status'        => $status,
			'result_url'    => isset( $res['result_url'] ) ? $res['result_url'] : '',
			'error_message' => $this->to_public_error_message( isset( $res['error_message'] ) ? $res['error_message'] : '' ),
			'product_id'    => $row ? (int) $row['product_id'] : 0,
			'variation_id'  => $row ? (int) $row['variation_id'] : 0,
		) );
	}

	/**
	 * List generation history for current session.
	 */
	public function history() {
		$this->verify_nonce();
		$session_id = $this->get_session_id();
		$page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
		$per_page = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : 6;
		if ( $page < 1 ) {
			$page = 1;
		}
		if ( $per_page < 1 || $per_page > 24 ) {
			$per_page = 6;
		}
		$offset = ( $page - 1 ) * $per_page;
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$total = (int) $wpdb->get_var(
			$wpdb->prepare(
				'SELECT COUNT(1) FROM %i WHERE session_id = %s AND status = %s AND result_image_url <> %s AND user_acknowledged = 1',
				$table,
				$session_id,
				'succeeded',
				''
			)
		);
		$total_pages = $per_page > 0 ? (int) ceil( $total / $per_page ) : 1;
		if ( $total_pages < 1 ) {
			$total_pages = 1;
		}
		if ( $page > $total_pages ) {
			$page = $total_pages;
			$offset = ( $page - 1 ) * $per_page;
		}
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT id, result_image_url FROM %i WHERE session_id = %s AND status = %s AND result_image_url <> %s AND user_acknowledged = 1 ORDER BY created_at DESC LIMIT %d OFFSET %d',
				$table,
				$session_id,
				'succeeded',
				'',
				$per_page,
				$offset
			),
			ARRAY_A
		);
		wp_send_json_success( array(
			'items'       => $rows,
			'session_id'  => $session_id,
			'page'        => $page,
			'per_page'    => $per_page,
			'total'       => $total,
			'total_pages' => $total_pages,
		) );
	}

	/**
	 * Return last 4 uploaded photos for current session (Recent uploads feature).
	 */
	public function recent_uploads() {
		$this->verify_nonce();
		if ( ! get_option( 'etryon_recent_uploads_enabled', '1' ) ) {
			wp_send_json_success( array( 'items' => array(), 'session_id' => $this->get_session_id() ) );
		}
		$session_id = $this->get_session_id();
		$api        = new Etryon_Api();
		$result     = $api->get_recent_uploads( $session_id );
		if ( ! empty( $result['error'] ) ) {
			wp_send_json_success( array( 'items' => array(), 'session_id' => $session_id ) );
		}
		$items = array();
		if ( ! empty( $result['items'] ) && is_array( $result['items'] ) ) {
			foreach ( $result['items'] as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$url = isset( $row['file_url'] ) ? (string) $row['file_url'] : ( isset( $row['url'] ) ? (string) $row['url'] : '' );
				if ( $url ) {
					$items[] = array( 'file_url' => $url );
				}
			}
		}
		wp_send_json_success( array( 'items' => $items, 'session_id' => $session_id ) );
	}

	/**
	 * Add to cart: if variation_id present and valid, add; else tell front to close modal and let user choose variant.
	 */
	public function add_to_cart() {
		$this->verify_nonce();
		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id  = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		if ( ! $product_id ) {
			wp_send_json_error( array( 'message' => __( 'Missing product.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
		}
		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			wp_send_json_error( array( 'message' => __( 'Product not found.', 'etryon-virtual-try-on' ) ) );
		}
		if ( $product->is_type( 'variable' ) ) {
			if ( ! $variation_id ) {
				wp_send_json_success( array( 'added' => false, 'need_variant' => true ) );
			}
			$variation = wc_get_product( $variation_id );
			if ( ! $variation || $variation->get_parent_id() != $product_id ) {
				wp_send_json_error( array( 'message' => __( 'Invalid variation.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
			}
		}
		$cart_item_key = WC()->cart->add_to_cart( $product_id, 1, $variation_id );
		if ( $cart_item_key ) {
			wp_send_json_success( array( 'added' => true ) );
		}
		wp_send_json_error( array( 'message' => __( 'Could not add to cart.', 'etryon-virtual-try-on' ) ) );
	}

	/**
	 * Resize large uploads and convert to JPEG before sending to Etryon storage.
	 *
	 * @param array $file $_FILES item.
	 * @return array{ file: array, cleanup?: string }
	 */
	private function normalize_upload_file( $file ) {
		$out = array(
			'file' => $file,
		);
		if ( empty( $file['tmp_name'] ) || ! is_readable( $file['tmp_name'] ) ) {
			return $out;
		}
		if ( ! function_exists( 'wp_get_image_editor' ) ) {
			require_once ABSPATH . 'wp-admin/includes/image.php';
		}
		$editor = wp_get_image_editor( $file['tmp_name'] );
		if ( is_wp_error( $editor ) ) {
			return $out;
		}
		$size = $editor->get_size();
		if ( is_wp_error( $size ) || empty( $size['width'] ) || empty( $size['height'] ) ) {
			return $out;
		}
		$max_long = (int) apply_filters( 'etryon_upload_max_long_edge', 1024 );
		if ( $max_long < 256 ) {
			$max_long = 256;
		}
		$needs_resize = max( (int) $size['width'], (int) $size['height'] ) > $max_long;
		$mime         = isset( $file['type'] ) ? strtolower( (string) $file['type'] ) : '';
		$needs_jpeg   = 'image/jpeg' !== $mime && 'image/jpg' !== $mime;
		if ( ! $needs_resize && ! $needs_jpeg ) {
			return $out;
		}
		if ( $needs_resize ) {
			$editor->resize( $max_long, $max_long, false );
		}
		$editor->set_quality( 86 );
		$dest = wp_tempnam( 'etryon-upload' );
		if ( ! $dest ) {
			return $out;
		}
		$dest_jpg = preg_replace( '/\.tmp$/', '.jpg', $dest );
		if ( $dest_jpg === $dest ) {
			$dest_jpg = $dest . '.jpg';
		}
		$saved = $editor->save( $dest_jpg, 'image/jpeg' );
		if ( is_wp_error( $saved ) || empty( $saved['path'] ) ) {
			if ( file_exists( $dest_jpg ) ) {
				wp_delete_file( $dest_jpg );
			}
			if ( file_exists( $dest ) ) {
				wp_delete_file( $dest );
			}
			return $out;
		}
		$file['tmp_name'] = $saved['path'];
		$file['name']     = 'photo.jpg';
		$file['type']     = 'image/jpeg';
		if ( file_exists( $saved['path'] ) ) {
			$file['size'] = filesize( $saved['path'] );
		}
		$out['file']    = $file;
		$out['cleanup'] = $saved['path'];
		return $out;
	}

	/**
	 * Handle photo upload: validate, normalize, store on Etryon (Supabase), return signed URL.
	 */
	public function upload_photo() {
		$this->verify_nonce();
		if ( ! isset( $_FILES['photo']['error'] ) || UPLOAD_ERR_OK !== (int) $_FILES['photo']['error'] ) {
			wp_send_json_error( array( 'message' => __( 'Upload failed.', 'etryon-virtual-try-on' ) ) );
		}
		$allowed = get_option( 'etryon_upload_allowed_types', 'jpg,jpeg,png,webp' );
		$allowed = array_map( 'trim', explode( ',', strtolower( $allowed ) ) );
		$max_bytes = (int) get_option( 'etryon_upload_max_bytes', 5242880 );
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Validated by size, extension, and image editor.
		$file = $_FILES['photo'];
		if ( $file['size'] > $max_bytes ) {
			wp_send_json_error( array( 'message' => __( 'File too large.', 'etryon-virtual-try-on' ) ) );
		}
		$ext = strtolower( pathinfo( $file['name'], PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, $allowed, true ) ) {
			wp_send_json_error( array( 'message' => __( 'File type not allowed.', 'etryon-virtual-try-on' ) ) );
		}

		$normalized = $this->normalize_upload_file( $file );
		$file       = $normalized['file'];
		$cleanup    = isset( $normalized['cleanup'] ) ? (string) $normalized['cleanup'] : '';

		$session_id = $this->get_session_id();
		$api        = new Etryon_Api();
		$result     = $api->upload_photo_file(
			$file['tmp_name'],
			isset( $file['name'] ) ? (string) $file['name'] : 'photo.jpg',
			isset( $file['type'] ) ? (string) $file['type'] : 'image/jpeg',
			$session_id
		);

		if ( $cleanup && file_exists( $cleanup ) ) {
			wp_delete_file( $cleanup );
		}

		if ( ! empty( $result['error'] ) ) {
			wp_send_json_error( array( 'message' => (string) $result['error'] ) );
		}

		if ( ! empty( $result['session_id'] ) ) {
			$session_id = (string) $result['session_id'];
		}

		wp_send_json_success(
			array(
				'url'        => (string) $result['url'],
				'session_id' => $session_id,
			)
		);
	}

	// phpcs:enable WordPress.Security.NonceVerification, WordPress.DB.DirectDatabaseQuery
}

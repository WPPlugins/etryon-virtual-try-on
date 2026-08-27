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

	/** @var array<string, mixed> */
	private $last_create_status_payload = array();

	/** @var array<int, array<string, mixed>> */
	private static $create_persist_queue = array();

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
		add_action( 'wp_ajax_etryon_apply_coupon', array( $this, 'apply_coupon' ) );
		add_action( 'wp_ajax_nopriv_etryon_apply_coupon', array( $this, 'apply_coupon' ) );
		add_action( 'wp_ajax_etryon_upload_photo', array( $this, 'upload_photo' ) );
		add_action( 'wp_ajax_nopriv_etryon_upload_photo', array( $this, 'upload_photo' ) );
		add_action( 'wp_ajax_etryon_prepare_garment', array( $this, 'prepare_garment' ) );
		add_action( 'wp_ajax_nopriv_etryon_prepare_garment', array( $this, 'prepare_garment' ) );
		add_action( 'wp_ajax_etryon_finalize_create', array( $this, 'finalize_create_loopback' ) );
		add_action( 'wp_ajax_nopriv_etryon_finalize_create', array( $this, 'finalize_create_loopback' ) );
		add_action( 'wp_ajax_etryon_check_tryon_allowed', array( $this, 'check_tryon_allowed' ) );
		add_action( 'wp_ajax_nopriv_etryon_check_tryon_allowed', array( $this, 'check_tryon_allowed' ) );
		add_action( 'wp_ajax_etryon_track_event', array( $this, 'track_event' ) );
		add_action( 'wp_ajax_nopriv_etryon_track_event', array( $this, 'track_event' ) );
		add_action( 'wp_ajax_etryon_style_verdict', array( $this, 'style_verdict' ) );
		add_action( 'wp_ajax_nopriv_etryon_style_verdict', array( $this, 'style_verdict' ) );
		add_action( 'etryon_finalize_create_task', array( __CLASS__, 'run_finalize_create_task_event' ), 10, 2 );
	}

	/** Return a cached, server-generated AI shopping guide for a completed task. */
	public function style_verdict() {
		$this->verify_nonce();
		if ( ! (bool) get_option( 'etryon_style_verdict_enabled', 0 ) ) {
			wp_send_json_success( array( 'status' => 'disabled' ) );
		}
		$task_id = isset( $_POST['task_id'] ) ? sanitize_text_field( wp_unslash( $_POST['task_id'] ) ) : '';
		if ( '' === $task_id ) {
			wp_send_json_error( array( 'message' => __( 'Try-on result is missing.', 'etryon-virtual-try-on' ) ) );
		}
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT task_id, status, result_image_url, product_id, variation_id FROM {$table} WHERE task_id = %s", $task_id ), ARRAY_A );
		if ( ! is_array( $row ) || 'succeeded' !== (string) $row['status'] || empty( $row['result_image_url'] ) ) {
			wp_send_json_error( array( 'message' => __( 'Try-on result is not ready.', 'etryon-virtual-try-on' ) ) );
		}
		$config = array(
			'language'          => (string) get_option( 'etryon_style_verdict_language', 'auto' ),
			'tone'              => (string) get_option( 'etryon_style_verdict_tone', 'friendly' ),
			'storefront_locale' => isset( $_POST['storefront_locale'] ) ? sanitize_text_field( wp_unslash( $_POST['storefront_locale'] ) ) : '',
		);
		$cache_key = 'etryon_style_verdict_' . md5( $task_id . '|' . $row['result_image_url'] . '|' . wp_json_encode( $config ) );
		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) ) wp_send_json_success( array( 'status' => 'ready', 'style_verdict' => $cached ) );
		$product = function_exists( 'wc_get_product' ) ? wc_get_product( (int) ( $row['variation_id'] ?: $row['product_id'] ) ) : false;
		$parent = $product && $product->is_type( 'variation' ) ? wc_get_product( $product->get_parent_id() ) : $product;
		$result = ( new Etryon_Api() )->get_style_verdict( array(
			'result_image_url' => esc_url_raw( $row['result_image_url'] ),
			'product_title' => $parent ? $parent->get_name() : '',
			'product_description' => $parent ? wp_strip_all_tags( $parent->get_short_description() ?: $parent->get_description() ) : '',
			'variant_title' => $product ? $product->get_name() : '',
			'language' => $config['language'], 'tone' => $config['tone'], 'storefront_locale' => $config['storefront_locale'],
		) );
		if ( ! empty( $result['error'] ) ) {
			wp_send_json_error( array(
				'message'    => $result['error'],
				'diagnostic' => isset( $result['diagnostic'] ) ? $result['diagnostic'] : '',
			) );
		}
		set_transient( $cache_key, $result['style_verdict'], DAY_IN_SECONDS );
		wp_send_json_success( array( 'status' => 'ready', 'style_verdict' => $result['style_verdict'] ) );
	}

	private function verify_nonce() {
		if ( ! check_ajax_referer( 'etryon_tryon', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Invalid security token.', 'etryon-virtual-try-on' ) ) );
		}
	}

	/**
	 * Convert WooCommerce price HTML into a compact customer-facing price string.
	 *
	 * WooCommerce adds screen-reader text such as "Original price was" and
	 * "Current price is" around sale prices. That is correct in product-page
	 * markup, but it becomes noisy when returned as plain text for our cards.
	 *
	 * @param string $price_html WooCommerce price HTML.
	 * @return string
	 */
	private function compact_price_text( $price_html ) {
		$html = (string) $price_html;
		if ( '' === $html ) {
			return '';
		}
		$html = preg_replace( '/<span\b[^>]*class=(["\']).*?\bscreen-reader-text\b.*?\1[^>]*>.*?<\/span>/is', ' ', $html );
		$text = html_entity_decode(
			wp_strip_all_tags( wp_specialchars_decode( (string) $html, ENT_QUOTES ) ),
			ENT_QUOTES,
			get_bloginfo( 'charset' )
		);
		$text = preg_replace( '/\b(?:Original price was|Current price is):?/i', ' ', (string) $text );
		$text = preg_replace( '/([0-9])\.(?=\s*[$€£¥])/', '$1 ', (string) $text );
		return trim( preg_replace( '/\s+/', ' ', (string) $text ) );
	}

	/**
	 * Build a compact plain-text product price for history cards.
	 *
	 * @param WC_Product $product WooCommerce product.
	 * @return string
	 */
	private function compact_product_price_text( $product ) {
		if ( ! $product || ! function_exists( 'wc_price' ) ) {
			return '';
		}

		$format_price = function ( $amount ) {
			if ( '' === $amount || null === $amount ) {
				return '';
			}
			return $this->compact_price_text( wc_price( (float) $amount ) );
		};

		if ( $product->is_type( 'variable' ) ) {
			$regular_min = $product->get_variation_regular_price( 'min', true );
			$regular_max = $product->get_variation_regular_price( 'max', true );
			$sale_min    = $product->get_variation_price( 'min', true );
			$sale_max    = $product->get_variation_price( 'max', true );

			$regular_text = $regular_min === $regular_max ? $format_price( $regular_min ) : trim( $format_price( $regular_min ) . ' - ' . $format_price( $regular_max ) );
			$sale_text    = $sale_min === $sale_max ? $format_price( $sale_min ) : trim( $format_price( $sale_min ) . ' - ' . $format_price( $sale_max ) );

			if ( '' === $sale_text ) {
				return $regular_text;
			}
			if ( '' !== $regular_text && $regular_text !== $sale_text ) {
				return trim( $regular_text . ' ' . $sale_text );
			}
			return $sale_text;
		}

		$regular_text = $format_price( $product->get_regular_price() );
		$price_text   = $format_price( $product->get_price() );

		if ( '' !== $regular_text && '' !== $price_text && $regular_text !== $price_text ) {
			return trim( $regular_text . ' ' . $price_text );
		}
		if ( '' !== $price_text ) {
			return $price_text;
		}
		if ( '' !== $regular_text ) {
			return $regular_text;
		}

		return $this->compact_price_text( $product->get_price_html() );
	}

	/**
	 * Store one anonymous storefront funnel event.
	 */
	public function track_event() {
		$this->verify_nonce();
		$allowed = array(
			'button_impression',
			'button_click',
			'modal_open',
			'upload_success',
			'generation_started',
			'generation_succeeded',
			'generation_failed',
			'add_to_cart',
			'view_cart',
			'offer_shown',
			'offer_clicked',
			'offer_dismissed',
			'style_verdict_requested',
			'style_verdict_succeeded',
			'style_verdict_failed',
			'style_verdict_shown',
			'style_verdict_clicked',
			'style_verdict_dismissed',
			'style_verdict_minimized',
		);
		$event_name = isset( $_POST['event_name'] ) ? sanitize_key( wp_unslash( $_POST['event_name'] ) ) : '';
		$event_id   = isset( $_POST['event_id'] ) ? sanitize_text_field( wp_unslash( $_POST['event_id'] ) ) : '';
		if ( ! in_array( $event_name, $allowed, true ) || '' === $event_id || strlen( $event_id ) > 64 ) {
			wp_send_json_error( array( 'message' => __( 'Invalid analytics event.', 'etryon-virtual-try-on' ) ), 400 );
		}

		global $wpdb;
		$table = Etryon_DB::table_analytics_events();
		$wpdb->query(
			$wpdb->prepare(
				'INSERT IGNORE INTO %i (event_id, event_name, session_id, product_id, variation_id, task_id, amount, currency, occurred_at) VALUES (%s, %s, %s, %d, %d, %s, %f, %s, %s)',
				$table,
				$event_id,
				$event_name,
				isset( $_POST['session_id'] ) ? substr( sanitize_text_field( wp_unslash( $_POST['session_id'] ) ), 0, 64 ) : '',
				isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0,
				isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0,
				isset( $_POST['task_id'] ) ? substr( sanitize_text_field( wp_unslash( $_POST['task_id'] ) ), 0, 64 ) : '',
				isset( $_POST['amount'] ) ? max( 0, (float) wc_format_decimal( wp_unslash( $_POST['amount'] ) ) ) : 0,
				isset( $_POST['currency'] ) ? substr( preg_replace( '/[^A-Z]/', '', strtoupper( sanitize_text_field( wp_unslash( $_POST['currency'] ) ) ) ), 0, 8 ) : '',
				current_time( 'mysql', true )
			)
		);
		wp_send_json_success( array( 'recorded' => true ) );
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
			return (string) $fallback;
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
		if ( isset( $_COOKIE['etryon_session'] ) ) {
			$cookie_sid = sanitize_text_field( wp_unslash( $_COOKIE['etryon_session'] ) );
			if ( $cookie_sid !== '' && strlen( $cookie_sid ) <= 64 ) {
				return $cookie_sid;
			}
		}
		$sid = 's_' . wp_generate_password( 24, false );
		if ( ! headers_sent() ) {
			setcookie( 'etryon_session', $sid, time() + 86400 * 30, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
		}
		return $sid;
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

	private function rollback_daily_usage( $identity_type, $identity_value ) {
		global $wpdb;
		$table = Etryon_DB::table_daily_usage();
		$today = wp_date( 'Y-m-d' );
		$wpdb->query(
			$wpdb->prepare(
				'UPDATE %i SET count = GREATEST(count - 1, 0), updated_at = %s WHERE usage_date = %s AND identity_type = %s AND identity_value = %s',
				$table,
				current_time( 'mysql' ),
				$today,
				$identity_type,
				$identity_value
			)
		);
	}

	private function get_daily_limit_error_message( $session_id ) {
		$identity = $this->get_daily_limit_identity( $session_id );
		$msg      = __( 'Daily try-on limit reached. Please try again tomorrow.', 'etryon-virtual-try-on' );
		if ( 'session' === $identity['type'] ) {
			$user_limit = $this->get_daily_limit_value_for_identity( 'user' );
			$limit      = $this->get_daily_limit_value_for_identity( 'session' );
			if ( null !== $user_limit && null !== $limit && $user_limit > $limit ) {
				$msg = __( 'Daily try-on limit reached. Please try again tomorrow, or log in to get more try-ons.', 'etryon-virtual-try-on' );
			}
		}
		return $msg;
	}

	/**
	 * @param string $session_id Session id.
	 * @return bool
	 */
	private function is_daily_limit_reached( $session_id ) {
		$identity = $this->get_daily_limit_identity( $session_id );
		$limit    = $this->get_daily_limit_value_for_identity( $identity['type'] );
		if ( null === $limit ) {
			return false;
		}
		global $wpdb;
		$table = Etryon_DB::table_daily_usage();
		$today = wp_date( 'Y-m-d' );
		$row   = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT count FROM %i WHERE usage_date = %s AND identity_type = %s AND identity_value = %s LIMIT 1',
				$table,
				$today,
				$identity['type'],
				$identity['value']
			),
			ARRAY_A
		);
		$count = isset( $row['count'] ) ? (int) $row['count'] : 0;
		return $count >= $limit;
	}

	private function get_insufficient_credits_message() {
		return __( 'Try-on is temporarily unavailable. Please try again later.', 'etryon-virtual-try-on' );
	}

	/**
	 * @return string|null Block reason for shoppers, or null when try-on may proceed.
	 */
	private function get_account_credits_block_reason() {
		$cache_key = 'etryon_cred_chk_' . md5( (string) get_option( 'etryon_api_key', '' ) );
		$cached    = get_transient( $cache_key );
		if ( is_string( $cached ) ) {
			return '' === $cached ? null : $cached;
		}

		$api     = new Etryon_Api();
		$credits = $api->get_credits();
		$block   = null;
		if ( ! empty( $credits['error'] ) ) {
			$err = (string) $credits['error'];
			if ( false !== stripos( $err, 'API key is not set' ) ) {
				$block = $this->get_insufficient_credits_message();
			}
		} else {
			$total = (int) ( $credits['subscription_remaining'] ?? 0 ) + (int) ( $credits['extra_remaining'] ?? 0 );
			if ( $total < 1 ) {
				$block = $this->get_insufficient_credits_message();
			}
		}

		set_transient( $cache_key, null === $block ? '' : $block, 45 );
		return $block;
	}

	private function send_insufficient_credits_json_error() {
		wp_send_json_error(
			array(
				'code'       => 'insufficient_credits',
				'message'    => $this->get_insufficient_credits_message(),
				'keep_photo' => 1,
			),
			402
		);
	}

	private function send_daily_limit_json_error( $session_id ) {
		wp_send_json_error(
			array(
				'code'       => 'daily_limit_reached',
				'message'    => $this->get_daily_limit_error_message( $session_id ),
				'keep_photo' => 1,
			),
			429
		);
	}

	/**
	 * Preflight: account credits + daily shopper limit (no increment).
	 */
	public function check_tryon_allowed() {
		$this->verify_nonce();
		$session_id = $this->get_session_id();

		$credits_block = $this->get_account_credits_block_reason();
		if ( null !== $credits_block ) {
			wp_send_json_success(
				array(
					'allowed' => false,
					'code'    => 'insufficient_credits',
					'message' => $credits_block,
				)
			);
		}

		if ( $this->is_daily_limit_reached( $session_id ) ) {
			wp_send_json_success(
				array(
					'allowed' => false,
					'code'    => 'daily_limit_reached',
					'message' => $this->get_daily_limit_error_message( $session_id ),
				)
			);
		}
		wp_send_json_success( array( 'allowed' => true ) );
	}

	/**
	 * @param string $session_id Session id.
	 * @return array{type: string, value: string}|null|false null = no limit, false = exceeded.
	 */
	private function try_increment_daily_limit( $session_id ) {
		$identity = $this->get_daily_limit_identity( $session_id );
		$limit    = $this->get_daily_limit_value_for_identity( $identity['type'] );
		if ( null === $limit ) {
			return null;
		}
		if ( $this->increment_daily_usage_or_fail( $identity['type'], $identity['value'], $limit ) ) {
			return $identity;
		}
		return false;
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

	private function is_public_http_url( $url ) {
		$url = trim( (string) $url );
		if ( $url === '' ) {
			return false;
		}
		$parts = wp_parse_url( $url );
		if ( empty( $parts['scheme'] ) || ! in_array( strtolower( $parts['scheme'] ), array( 'http', 'https' ), true ) ) {
			return false;
		}
		if ( empty( $parts['host'] ) ) {
			return false;
		}
		return false !== wp_http_validate_url( $url );
	}

	/**
	 * @param int    $product_id   Product ID.
	 * @param int    $variation_id Variation ID.
	 * @param string $garment_url  Source garment URL.
	 * @return string
	 */
	private function garment_etryon_cache_key( $product_id, $variation_id, $garment_url ) {
		return 'etryon_prep_g_' . md5( (int) $product_id . '|' . (int) $variation_id . '|' . trim( (string) $garment_url ) );
	}

	/**
	 * @param int    $product_id   Product ID.
	 * @param int    $variation_id Variation ID.
	 * @param string $garment_url  Source garment URL.
	 * @return string
	 */
	private function get_garment_etryon_cache( $product_id, $variation_id, $garment_url ) {
		$cached = get_transient( $this->garment_etryon_cache_key( $product_id, $variation_id, $garment_url ) );
		return is_string( $cached ) && $cached !== '' ? $cached : '';
	}

	/**
	 * @param int    $product_id   Product ID.
	 * @param int    $variation_id Variation ID.
	 * @param string $garment_url  Source garment URL.
	 * @param string $etryon_url   Hosted garment URL.
	 */
	private function set_garment_etryon_cache( $product_id, $variation_id, $garment_url, $etryon_url ) {
		$etryon_url = trim( (string) $etryon_url );
		if ( '' === $etryon_url ) {
			return;
		}
		set_transient(
			$this->garment_etryon_cache_key( $product_id, $variation_id, $garment_url ),
			$etryon_url,
			HOUR_IN_SECONDS
		);
	}

	/**
	 * @param string $url URL to inspect.
	 * @return bool
	 */
	private function is_etryon_hosted_garment_url( $url ) {
		$url = strtolower( trim( (string) $url ) );
		if ( '' === $url ) {
			return false;
		}
		if ( false !== strpos( $url, 'supabase.co/storage' ) ) {
			return true;
		}
		return (bool) apply_filters( 'etryon_is_hosted_garment_url', false, $url );
	}

	/**
	 * Upload garment to Etryon storage when possible and cache the hosted URL.
	 *
	 * @param string     $garment_url  Storefront garment URL.
	 * @param int        $product_id   Product ID.
	 * @param int        $variation_id Variation ID.
	 * @param Etryon_Api $api          API client.
	 * @return array{ url?: string, error?: string }
	 */
	private function ensure_garment_on_etryon( $garment_url, $product_id, $variation_id, $api ) {
		$garment_url = trim( (string) $garment_url );
		if ( '' === $garment_url ) {
			return array( 'error' => __( 'Missing garment image URL.', 'etryon-virtual-try-on' ) );
		}

		$cached = $this->get_garment_etryon_cache( $product_id, $variation_id, $garment_url );
		if ( $cached ) {
			return array( 'url' => $cached );
		}
		if ( $this->is_etryon_hosted_garment_url( $garment_url ) ) {
			$this->set_garment_etryon_cache( $product_id, $variation_id, $garment_url, $garment_url );
			return array( 'url' => $garment_url );
		}

		$file = $this->resolve_garment_file_for_upload( $garment_url, $product_id, $variation_id );
		if ( $file ) {
			$upload = $api->upload_garment_file(
				$file['path'],
				$file['filename'],
				$file['mime'],
				$product_id,
				$variation_id
			);
			if ( ! empty( $upload['url'] ) ) {
				$url = (string) $upload['url'];
				$this->set_garment_etryon_cache( $product_id, $variation_id, $garment_url, $url );
				return array( 'url' => $url );
			}
			$error_msg = ! empty( $upload['error'] ) ? (string) $upload['error'] : __( 'Garment upload failed.', 'etryon-virtual-try-on' );
			return array( 'error' => $error_msg );
		}

		if ( $this->is_public_http_url( $garment_url ) ) {
			$tmp = download_url( $garment_url, 30 );
			if ( ! is_wp_error( $tmp ) ) {
				$mime   = wp_get_image_mime( $tmp );
				$upload = array();
				if ( $mime && $this->is_allowed_garment_mime( $mime ) ) {
					$upload = $api->upload_garment_file(
						$tmp,
						basename( wp_parse_url( $garment_url, PHP_URL_PATH ) ?: 'garment.jpg' ),
						(string) $mime,
						$product_id,
						$variation_id
					);
				}
				wp_delete_file( $tmp );
				if ( ! empty( $upload['url'] ) ) {
					$url = (string) $upload['url'];
					$this->set_garment_etryon_cache( $product_id, $variation_id, $garment_url, $url );
					return array( 'url' => $url );
				}
			}
		}

		return array( 'url' => $garment_url );
	}

	/**
	 * Pre-upload garment image to Etryon storage (storefront prefetch).
	 */
	public function prepare_garment() {
		$this->verify_nonce();
		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		$garment_url  = isset( $_POST['garment_url'] ) ? esc_url_raw( wp_unslash( $_POST['garment_url'] ) ) : '';
		if ( ! $product_id || ! $garment_url ) {
			wp_send_json_error( array( 'message' => __( 'Missing required fields.', 'etryon-virtual-try-on' ) ) );
		}
		$cached = $this->get_garment_etryon_cache( $product_id, $variation_id, $garment_url );
		if ( $cached ) {
			wp_send_json_success(
				array(
					'url'    => $cached,
					'cached' => true,
				)
			);
		}
		$result = $this->ensure_garment_on_etryon( $garment_url, $product_id, $variation_id, new Etryon_Api() );
		if ( ! empty( $result['error'] ) ) {
			wp_send_json_error( array( 'message' => (string) $result['error'] ) );
		}
		wp_send_json_success(
			array(
				'url'    => (string) $result['url'],
				'cached' => false,
			)
		);
	}

	/**
	 * Resolve garment URL for create_task (cached Etryon URL preferred).
	 *
	 * @param string     $garment_url  Storefront garment URL.
	 * @param int        $product_id   Product ID.
	 * @param int        $variation_id Variation ID.
	 * @param Etryon_Api $api          API client.
	 * @return array{ url?: string, error?: string }
	 */
	private function prepare_garment_url_for_task( $garment_url, $product_id, $variation_id, $api ) {
		$garment_url = trim( (string) $garment_url );
		$cached      = $this->get_garment_etryon_cache( $product_id, $variation_id, $garment_url );
		if ( $cached ) {
			return array( 'url' => $cached );
		}
		$use_public = apply_filters( 'etryon_use_public_garment_url', true, $garment_url, $product_id, $variation_id );
		if ( $use_public && $this->is_public_http_url( $garment_url ) ) {
			return array( 'url' => $garment_url );
		}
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
			$url = (string) $upload['url'];
			$this->set_garment_etryon_cache( $product_id, $variation_id, $garment_url, $url );
			return array( 'url' => $url );
		}
		$error_msg = ! empty( $upload['error'] ) ? (string) $upload['error'] : __( 'Garment upload failed.', 'etryon-virtual-try-on' );
		return array( 'error' => $error_msg );
	}

	/**
	 * Read task status from local DB only (no upstream API call).
	 *
	 * @param string $task_id Task id.
	 * @return array<string, mixed>
	 */
	private function local_task_status_payload( $task_id ) {
		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row   = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT status, result_image_url, error_message, product_id, variation_id FROM %i WHERE task_id = %s LIMIT 1',
				$table,
				$task_id
			),
			ARRAY_A
		);
		if ( ! $row ) {
			return array(
				'status'        => 'pending',
				'result_url'    => '',
				'error_message' => '',
				'product_id'    => 0,
				'variation_id'  => 0,
			);
		}
		return array(
			'status'        => (string) $row['status'],
			'result_url'    => (string) $row['result_image_url'],
			'error_message' => $this->to_public_error_message( $row['error_message'] ),
			'product_id'    => (int) $row['product_id'],
			'variation_id'  => (int) $row['variation_id'],
		);
	}

	/**
	 * Create try-on task: validate input, call API, insert row.
	 */
	public function create_task() {
		$this->verify_nonce();
		$this->last_create_status_payload = array();
		$photo_url    = isset( $_POST['photo_url'] ) ? esc_url_raw( wp_unslash( $_POST['photo_url'] ) ) : '';
		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		$garment_url  = isset( $_POST['garment_url'] ) ? esc_url_raw( wp_unslash( $_POST['garment_url'] ) ) : '';
		if ( ! $product_id || ! $garment_url || ! $photo_url ) {
			wp_send_json_error( array( 'message' => __( 'Missing required fields.', 'etryon-virtual-try-on' ) ) );
		}
		$session_id = $this->get_session_id();
		$client_request_id = isset( $_POST['client_request_id'] ) ? sanitize_text_field( wp_unslash( $_POST['client_request_id'] ) ) : '';
		if ( ! $client_request_id || ! preg_match( '/^[a-f0-9-]{16,64}$/i', $client_request_id ) ) {
			$client_request_id = wp_generate_uuid4();
		}
		set_transient( 'etryon_cr_' . md5( $client_request_id ), 'pending', 900 );
		global $wpdb;
		$table    = Etryon_DB::table_generations();
		$existing = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT task_id FROM %i WHERE client_request_id = %s AND task_id <> %s ORDER BY id DESC LIMIT 1',
				$table,
				$client_request_id,
				''
			),
			ARRAY_A
		);
		if ( $existing && ! empty( $existing['task_id'] ) ) {
			$task_id = (string) $existing['task_id'];
			set_transient( 'etryon_cr_' . md5( $client_request_id ), $task_id, 900 );
			wp_send_json_success(
				array_merge(
					array(
						'task_id'           => $task_id,
						'session_id'        => $session_id,
						'client_request_id' => $client_request_id,
						'idempotent_hit'    => true,
					),
					$this->local_task_status_payload( $task_id )
				)
			);
		}
		$credits_block = $this->get_account_credits_block_reason();
		if ( null !== $credits_block ) {
			delete_transient( 'etryon_cr_' . md5( $client_request_id ) );
			$this->send_insufficient_credits_json_error();
		}

		$limit_identity = $this->try_increment_daily_limit( $session_id );
		if ( false === $limit_identity ) {
			delete_transient( 'etryon_cr_' . md5( $client_request_id ) );
			$this->send_daily_limit_json_error( $session_id );
		}

		$payload = array(
			'photo_url'         => $photo_url,
			'garment_url'       => $garment_url,
			'product_id'        => $product_id,
			'variation_id'      => $variation_id,
			'session_id'        => $session_id,
			'client_request_id' => $client_request_id,
			'limit_identity'    => $limit_identity,
		);
		if ( function_exists( 'ignore_user_abort' ) ) {
			ignore_user_abort( true );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 240 );
		}
		$this->execute_create_task_payload( $payload );
		$err_key = 'etryon_cr_err_' . md5( $client_request_id );
		$err     = get_transient( $err_key );
		if ( is_string( $err ) && $err !== '' ) {
			$err_payload = array(
				'message' => $this->to_public_error_message( $err, __( 'Something went wrong. Please try again.', 'etryon-virtual-try-on' ) ),
			);
			if ( false !== strpos( $err, 'Daily try-on limit reached' ) ) {
				$err_payload['code']       = 'daily_limit_reached';
				$err_payload['keep_photo'] = 1;
				wp_send_json_error( $err_payload, 429 );
			}
			if ( $err === $this->get_insufficient_credits_message() ) {
				$err_payload['code']       = 'insufficient_credits';
				$err_payload['keep_photo'] = 1;
				wp_send_json_error( $err_payload, 402 );
			}
			wp_send_json_error( $err_payload );
		}
		$cached = get_transient( 'etryon_cr_' . md5( $client_request_id ) );
		$task_id = ( is_string( $cached ) && $cached !== '' && $cached !== 'pending' ) ? $cached : '';
		if ( ! $task_id ) {
			wp_send_json_error( array( 'message' => __( 'Failed to create try-on task.', 'etryon-virtual-try-on' ) ) );
		}
		$status_payload = ! empty( $this->last_create_status_payload )
			? $this->last_create_status_payload
			: $this->local_task_status_payload( $task_id );
		$this->respond_create_task_success(
			array_merge(
				array(
					'task_id'           => $task_id,
					'session_id'        => $session_id,
					'client_request_id' => $client_request_id,
				),
				$status_payload
			)
		);
	}

	/**
	 * @param array<string, mixed> $item Persist payload.
	 */
	private function queue_create_task_persist( array $item ) {
		self::$create_persist_queue[] = $item;
	}

	/**
	 * Send JSON to the client, then finalize in-process or via WP Cron (never block xhr on mod_php).
	 *
	 * @param array<string, mixed> $data Success payload.
	 */
	private function respond_create_task_success( array $data ) {
		if ( function_exists( 'ignore_user_abort' ) ) {
			ignore_user_abort( true );
		}

		status_header( 200 );
		nocache_headers();
		header( 'Content-Type: application/json; charset=' . get_option( 'blog_charset' ) );
		$body = wp_json_encode(
			array(
				'success' => true,
				'data'    => $data,
			)
		);
		header( 'Content-Length: ' . (string) strlen( $body ) );
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON response body.
		echo $body;

		$can_detach = function_exists( 'fastcgi_finish_request' ) || function_exists( 'litespeed_finish_request' );
		if ( $can_detach ) {
			if ( function_exists( 'fastcgi_finish_request' ) ) {
				fastcgi_finish_request();
			} else {
				litespeed_finish_request();
			}
			self::flush_create_task_persist_queue();
			exit;
		}

		while ( ob_get_level() > 0 ) {
			ob_end_flush();
		}
		flush();

		$this->schedule_finalize_after_response();
		exit;
	}

	/**
	 * Queue finalize work on WP Cron so the create_task xhr can return after api_create_ms.
	 */
	private function schedule_finalize_after_response() {
		if ( empty( self::$create_persist_queue ) ) {
			return;
		}
		$items = self::$create_persist_queue;
		self::$create_persist_queue = array();

		foreach ( $items as $item ) {
			$task_id = isset( $item['task_id'] ) ? (string) $item['task_id'] : '';
			if ( '' === $task_id ) {
				continue;
			}
			$api_status = isset( $item['api_status'] ) ? (string) $item['api_status'] : 'pending';
			$this->dispatch_finalize_create_loopback( $task_id, $api_status );
			$args = array( $task_id, $api_status );
			if ( ! wp_next_scheduled( 'etryon_finalize_create_task', $args ) ) {
				wp_schedule_single_event( time() + 10, 'etryon_finalize_create_task', $args );
			}
		}

		if ( function_exists( 'spawn_cron' ) ) {
			spawn_cron();
		}
	}

	/**
	 * WP Cron worker: sync task status / schedule background poll after create response.
	 *
	 * @param string $task_id    Task id.
	 * @param string $api_status API status from create response.
	 */
	public static function run_finalize_create_task_event( $task_id, $api_status ) {
		$task_id    = (string) $task_id;
		$api_status = (string) $api_status;
		if ( '' === $task_id ) {
			return;
		}
		$lock_key = 'etryon_task_sync_' . md5( $task_id );
		if ( get_transient( $lock_key ) ) {
			return;
		}
		set_transient( $lock_key, '1', 120 );
		try {
			self::get_instance()->finalize_create_task_persist(
				array(
					'task_id'    => $task_id,
					'api_status' => $api_status,
				)
			);
		} finally {
			delete_transient( $lock_key );
		}
	}

	/**
	 * Non-blocking loopback to sync task status after create (mod_php / async persist).
	 *
	 * @param string $task_id    Task id.
	 * @param string $api_status API status from create response.
	 */
	private function dispatch_finalize_create_loopback( $task_id, $api_status ) {
		$task_id    = (string) $task_id;
		$api_status = (string) $api_status;
		if ( '' === $task_id ) {
			return;
		}
		$token = wp_generate_password( 32, false );
		set_transient( 'etryon_fin_tok_' . md5( $task_id ), $token, 300 );
		$url = add_query_arg(
			array(
				'action'     => 'etryon_finalize_create',
				'task_id'    => rawurlencode( $task_id ),
				'api_status' => rawurlencode( $api_status ),
				'token'      => rawurlencode( $token ),
			),
			admin_url( 'admin-ajax.php' )
		);
		wp_remote_get(
			$url,
			array(
				'timeout'   => 0.01,
				'blocking'  => false,
				'sslverify' => apply_filters( 'https_local_ssl_verify', false ),
			)
		);
	}

	/**
	 * Loopback worker for deferred create persist (token auth, no nonce).
	 */
	public function finalize_create_loopback() {
		$task_id    = isset( $_REQUEST['task_id'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['task_id'] ) ) : '';
		$api_status = isset( $_REQUEST['api_status'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['api_status'] ) ) : 'pending';
		$token      = isset( $_REQUEST['token'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['token'] ) ) : '';
		if ( '' === $task_id || '' === $token ) {
			status_header( 400 );
			exit;
		}
		$expected = get_transient( 'etryon_fin_tok_' . md5( $task_id ) );
		if ( ! is_string( $expected ) || ! hash_equals( $expected, $token ) ) {
			status_header( 403 );
			exit;
		}
		delete_transient( 'etryon_fin_tok_' . md5( $task_id ) );
		self::run_finalize_create_task_event( $task_id, $api_status );
		status_header( 204 );
		exit;
	}

	/**
	 * Run queued create_task follow-up (status sync, poll schedule) after the client response.
	 */
	public static function flush_create_task_persist_queue() {
		if ( empty( self::$create_persist_queue ) ) {
			return;
		}
		$ajax  = self::get_instance();
		$items = self::$create_persist_queue;
		self::$create_persist_queue = array();
		foreach ( $items as $item ) {
			$ajax->finalize_create_task_persist( $item );
		}
	}

	/**
	 * @param array<string, mixed> $item Row payload.
	 */
	private function insert_create_task_row( array $item ) {
		$task_id           = isset( $item['task_id'] ) ? (string) $item['task_id'] : '';
		$client_request_id = isset( $item['client_request_id'] ) ? (string) $item['client_request_id'] : '';
		$session_id        = isset( $item['session_id'] ) ? (string) $item['session_id'] : '';
		$product_id        = isset( $item['product_id'] ) ? absint( $item['product_id'] ) : 0;
		$variation_id      = isset( $item['variation_id'] ) ? absint( $item['variation_id'] ) : 0;
		$row_status        = isset( $item['status'] ) ? (string) $item['status'] : 'pending';
		$result_image_url  = isset( $item['result_image_url'] ) ? (string) $item['result_image_url'] : '';
		$generation_seconds = isset( $item['generation_seconds'] ) && null !== $item['generation_seconds'] ? max( 0, (int) $item['generation_seconds'] ) : null;
		if ( ! in_array( $row_status, array( 'pending', 'succeeded', 'failed' ), true ) ) {
			$row_status = 'pending';
		}
		if ( ! $task_id || ! $client_request_id ) {
			return;
		}

		global $wpdb;
		$table      = Etryon_DB::table_generations();
		$retention  = get_option( 'etryon_generated_retention_days', '7' );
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
					'client_request_id' => $client_request_id,
					'session_id'        => $session_id,
					'product_id'        => $product_id,
					'variation_id'      => $variation_id,
					'status'            => $row_status,
					'result_image_url'  => $result_image_url,
					'generation_seconds' => $generation_seconds,
					'user_acknowledged' => 0,
					'created_at'        => current_time( 'mysql' ),
					'expires_at'        => $expires_at,
				)
			);
			return;
		}
		$update = array( 'client_request_id' => $client_request_id );
		if ( 'pending' !== $row_status ) {
			$update['status'] = $row_status;
		}
		if ( '' !== $result_image_url ) {
			$update['result_image_url'] = $result_image_url;
		}
		if ( null !== $generation_seconds ) {
			$update['generation_seconds'] = $generation_seconds;
		}
		$wpdb->update(
			$table,
			$update,
			array( 'id' => (int) $existing_row_id )
		);
	}

	/**
	 * @param array<string, mixed> $item Persist payload.
	 */
	private function finalize_create_task_persist( array $item ) {
		$task_id    = isset( $item['task_id'] ) ? (string) $item['task_id'] : '';
		$api_status = isset( $item['api_status'] ) ? (string) $item['api_status'] : 'pending';
		if ( ! $task_id ) {
			return;
		}

		global $wpdb;
		$table = Etryon_DB::table_generations();
		$row   = $wpdb->get_row(
			$wpdb->prepare(
				'SELECT status, result_image_url FROM %i WHERE task_id = %s LIMIT 1',
				$table,
				$task_id
			),
			ARRAY_A
		);
		if ( $row && 'succeeded' === $row['status'] && ! empty( $row['result_image_url'] ) ) {
			return;
		}

		if ( 'succeeded' === $api_status ) {
			$api        = new Etryon_Api();
			$status_res = $api->get_task_status( $task_id );
			Etryon_Background_Poll::sync_task_from_api_status( $task_id, $status_res );
			return;
		}
		Etryon_Background_Poll::schedule_poll( $task_id );
	}

	/**
	 * Create try-on task via Etryon API and persist local generation row.
	 *
	 * @param array<string, mixed> $payload Dispatch payload.
	 */
	private function execute_create_task_payload( array $payload ) {
		if ( function_exists( 'ignore_user_abort' ) ) {
			ignore_user_abort( true );
		}
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 240 );
		}

		$photo_url         = isset( $payload['photo_url'] ) ? (string) $payload['photo_url'] : '';
		$garment_url       = isset( $payload['garment_url'] ) ? (string) $payload['garment_url'] : '';
		$product_id        = isset( $payload['product_id'] ) ? absint( $payload['product_id'] ) : 0;
		$variation_id      = isset( $payload['variation_id'] ) ? absint( $payload['variation_id'] ) : 0;
		$session_id        = isset( $payload['session_id'] ) ? (string) $payload['session_id'] : '';
		$client_request_id = isset( $payload['client_request_id'] ) ? (string) $payload['client_request_id'] : '';
		$limit_identity    = isset( $payload['limit_identity'] ) ? $payload['limit_identity'] : null;

		if ( ! $photo_url || ! $garment_url || ! $client_request_id ) {
			return;
		}

		$api = new Etryon_Api();
		$garment = $this->prepare_garment_url_for_task( $garment_url, $product_id, $variation_id, $api );
		if ( ! empty( $garment['error'] ) ) {
			if ( is_array( $limit_identity ) && ! empty( $limit_identity['type'] ) && ! empty( $limit_identity['value'] ) ) {
				$this->rollback_daily_usage( $limit_identity['type'], $limit_identity['value'] );
			}
			delete_transient( 'etryon_cr_' . md5( $client_request_id ) );
			set_transient( 'etryon_cr_err_' . md5( $client_request_id ), (string) $garment['error'], 900 );
			return;
		}
		$garment_url = isset( $garment['url'] ) ? (string) $garment['url'] : $garment_url;

		$background_choice = Etryon_Settings::get_instance()->pick_background_key_for_generation( $product_id );
		$product_title      = '';
		$variant_title      = '';
		$product            = function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;
		if ( $product ) {
			$product_title = wp_strip_all_tags( (string) $product->get_name() );
		}
		if ( $variation_id && function_exists( 'wc_get_product' ) ) {
			$variation = wc_get_product( $variation_id );
			if ( $variation ) {
				if ( function_exists( 'wc_get_formatted_variation' ) ) {
					$variant_title = wp_strip_all_tags( (string) wc_get_formatted_variation( $variation, true, true, true ) );
				}
				if ( '' === trim( $variant_title ) ) {
					$variant_title = wp_strip_all_tags( (string) $variation->get_name() );
				}
			}
		}

		$result = $api->create_task(
			array(
				'user_photo_url'    => $photo_url,
				'garment_image_url' => $garment_url,
				'product_title'     => $product_title,
				'variant_title'     => $variant_title,
				'aspect_ratio'      => get_option( 'etryon_aspect_ratio', '1:1' ),
				'background'        => $background_choice,
				'beauty_enabled'    => ( (int) get_option( 'etryon_beauty_enabled', 0 ) ) ? true : false,
				'client_request_id' => $client_request_id,
			)
		);

		if ( ! empty( $result['error'] ) ) {
			if ( null !== $limit_identity ) {
				$this->rollback_daily_usage( $limit_identity['type'], $limit_identity['value'] );
			}
			delete_transient( 'etryon_cr_' . md5( $client_request_id ) );
			set_transient( 'etryon_cr_err_' . md5( $client_request_id ), (string) $result['error'], 900 );
			return;
		}

		$task_id = isset( $result['task_id'] ) ? $result['task_id'] : '';
		if ( ! $task_id ) {
			if ( null !== $limit_identity ) {
				$this->rollback_daily_usage( $limit_identity['type'], $limit_identity['value'] );
			}
			delete_transient( 'etryon_cr_' . md5( $client_request_id ) );
			set_transient( 'etryon_cr_err_' . md5( $client_request_id ), __( 'No task ID returned.', 'etryon-virtual-try-on' ), 900 );
			return;
		}

		$api_status = isset( $result['status'] ) ? (string) $result['status'] : 'pending';
		$result_url = isset( $result['result_url'] ) ? (string) $result['result_url'] : '';
		$generation_seconds = isset( $result['generation_seconds'] ) && null !== $result['generation_seconds'] ? max( 0, (int) $result['generation_seconds'] ) : null;

		set_transient( 'etryon_cr_' . md5( $client_request_id ), $task_id, 900 );
		delete_transient( 'etryon_cr_err_' . md5( $client_request_id ) );
		delete_transient( 'etryon_cred_chk_' . md5( (string) get_option( 'etryon_api_key', '' ) ) );

		$this->last_create_status_payload = array(
			'status'        => $api_status,
			'result_url'    => $result_url,
			'error_message' => '',
			'product_id'    => $product_id,
			'variation_id'  => $variation_id,
			'generation_seconds' => $generation_seconds,
		);

		$row_status = ( 'succeeded' === $api_status && '' !== $result_url ) ? 'succeeded' : 'pending';

		$this->insert_create_task_row(
			array(
				'task_id'           => $task_id,
				'client_request_id' => $client_request_id,
				'session_id'        => $session_id,
				'product_id'        => $product_id,
				'variation_id'      => $variation_id,
				'status'            => $row_status,
				'result_image_url'  => $result_url,
				'generation_seconds' => $generation_seconds,
			)
		);

		if ( 'succeeded' === $api_status && '' === $result_url ) {
			$this->dispatch_finalize_create_loopback( $task_id, $api_status );
		}

		if ( ! ( 'succeeded' === $api_status && '' !== $result_url ) ) {
			$this->queue_create_task_persist(
				array(
					'task_id'    => $task_id,
					'api_status' => $api_status,
				)
			);
		}
	}

	/**
	 * Mark a generation as viewed (shown in storefront history after success).
	 */
	public function commit_task() {
		$this->verify_nonce();
		$task_id = isset( $_POST['task_id'] ) ? sanitize_text_field( wp_unslash( $_POST['task_id'] ) ) : '';
		if ( ! $task_id ) {
			wp_send_json_error( array( 'message' => __( 'Missing task_id.', 'etryon-virtual-try-on' ) ) );
		}
		$this->get_session_id();

		global $wpdb;
		$table = Etryon_DB::table_generations();
		$updated = $wpdb->update(
			$table,
			array( 'user_acknowledged' => 1 ),
			array(
				'task_id'           => $task_id,
				'user_acknowledged' => 0,
			),
			array( '%d' ),
			array( '%s', '%d' )
		);
		if ( false === $updated ) {
			wp_send_json_error( array( 'message' => __( 'Task not found.', 'etryon-virtual-try-on' ) ) );
		}
		if ( 0 === $updated ) {
			$already = $wpdb->get_var(
				$wpdb->prepare(
					'SELECT id FROM %i WHERE task_id = %s AND user_acknowledged = 1 LIMIT 1',
					$table,
					$task_id
				)
			);
			if ( ! $already ) {
				wp_send_json_error( array( 'message' => __( 'Task not found.', 'etryon-virtual-try-on' ) ) );
			}
		}
		wp_send_json_success( array( 'task_id' => $task_id ) );
	}

	/**
	 * Resolve task status from local row or etryon API (fast path for succeeded preview URL).
	 *
	 * @param string $task_id Task id.
	 * @return array<string, mixed>
	 */
	private function resolve_task_status_payload( $task_id ) {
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
			$result_url = (string) $row['result_image_url'];
			if ( 'succeeded' === $row['status'] && '' === $result_url ) {
				$api_res = $this->fetch_and_sync_task_status( $task_id );
				if ( $api_res ) {
					return $api_res;
				}
			}
			return array(
				'status'        => $row['status'],
				'result_url'    => $result_url,
				'error_message' => $this->to_public_error_message( $row['error_message'] ),
				'product_id'    => (int) $row['product_id'],
				'variation_id'  => (int) $row['variation_id'],
			);
		}

		$api_res = $this->fetch_and_sync_task_status( $task_id );
		if ( $api_res ) {
			return $api_res;
		}

		if ( $row && isset( $row['status'] ) ) {
			return array(
				'status'        => 'pending',
				'result_url'    => '',
				'error_message' => '',
				'product_id'    => (int) $row['product_id'],
				'variation_id'  => (int) $row['variation_id'],
			);
		}

		return array(
			'status'        => 'pending',
			'result_url'    => '',
			'error_message' => '',
			'product_id'    => 0,
			'variation_id'  => 0,
		);
	}

	/**
	 * @param string $task_id Task id.
	 * @return array<string, mixed>|null
	 */
	private function fetch_and_sync_task_status( $task_id ) {
		global $wpdb;
		$table    = Etryon_DB::table_generations();
		$lock_key = 'etryon_task_sync_' . md5( $task_id );
		$wait_ms  = 0;

		while ( get_transient( $lock_key ) && $wait_ms < 10000 ) {
			usleep( 100000 );
			$wait_ms += 100;
			$cached = $this->local_task_status_payload( $task_id );
			if ( 'succeeded' === $cached['status'] && '' !== $cached['result_url'] ) {
				return $cached;
			}
			if ( 'failed' === $cached['status'] ) {
				return $cached;
			}
		}

		if ( get_transient( $lock_key ) ) {
			$cached = $this->local_task_status_payload( $task_id );
			if ( 'pending' !== $cached['status'] || '' !== $cached['result_url'] ) {
				return $cached;
			}
		}

		set_transient( $lock_key, '1', 120 );
		try {
			$api   = new Etryon_Api();
			$res   = $api->get_task_status( $task_id );
			$status = isset( $res['status'] ) ? (string) $res['status'] : 'pending';
			if ( 'pending' === $status ) {
				return null;
			}
			if ( in_array( $status, array( 'succeeded', 'failed' ), true ) ) {
				Etryon_Background_Poll::sync_task_from_api_status( $task_id, $res );
				$row = $wpdb->get_row(
					$wpdb->prepare(
						'SELECT status, result_image_url, error_message, product_id, variation_id FROM %i WHERE task_id = %s',
						$table,
						$task_id
					),
					ARRAY_A
				);
				if ( $row ) {
					return array(
						'status'        => (string) $row['status'],
						'result_url'    => (string) $row['result_image_url'],
						'error_message' => $this->to_public_error_message( $row['error_message'] ),
						'product_id'    => (int) $row['product_id'],
						'variation_id'  => (int) $row['variation_id'],
					);
				}
			}
		} finally {
			delete_transient( $lock_key );
		}

		return null;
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
		wp_send_json_success( $this->resolve_task_status_payload( $task_id ) );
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
				'SELECT id, result_image_url, product_id, variation_id FROM %i WHERE session_id = %s AND status = %s AND result_image_url <> %s AND user_acknowledged = 1 ORDER BY created_at DESC LIMIT %d OFFSET %d',
				$table,
				$session_id,
				'succeeded',
				'',
				$per_page,
				$offset
			),
			ARRAY_A
		);
		$items = array();
		foreach ( $rows as $row ) {
			$product_id   = isset( $row['product_id'] ) ? absint( $row['product_id'] ) : 0;
			$variation_id = isset( $row['variation_id'] ) ? absint( $row['variation_id'] ) : 0;
			$product      = $product_id && function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : null;
			$variation    = $variation_id && function_exists( 'wc_get_product' ) ? wc_get_product( $variation_id ) : null;
			$image_id     = 0;
			if ( $variation && $variation->get_image_id() ) {
				$image_id = (int) $variation->get_image_id();
			} elseif ( $product && $product->get_image_id() ) {
				$image_id = (int) $product->get_image_id();
			}
			$price_text = '';
			if ( $product ) {
				$price_text = $this->compact_product_price_text( $product );
			}
			$items[] = array(
				'id'               => isset( $row['id'] ) ? (int) $row['id'] : 0,
				'result_image_url' => isset( $row['result_image_url'] ) ? (string) $row['result_image_url'] : '',
				'product_id'       => $product_id,
				'variation_id'     => $variation_id,
				'product_title'    => $product ? wp_strip_all_tags( $product->get_name() ) : '',
				'product_price'    => $price_text,
				'product_url'      => $product ? get_permalink( $product_id ) : '',
				'product_image'    => $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : '',
			);
		}
		wp_send_json_success( array(
			'items'       => $items,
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
	private function posted_variation_attributes() {
		$attributes = array();
		foreach ( $_POST as $key => $value ) {
			if ( 0 !== strpos( (string) $key, 'attribute_' ) ) {
				continue;
			}
			$attr_key = wc_clean( wp_unslash( (string) $key ) );
			$attr_val = is_scalar( $value ) ? wc_clean( wp_unslash( (string) $value ) ) : '';
			if ( '' !== $attr_key && '' !== $attr_val ) {
				$attributes[ $attr_key ] = $attr_val;
			}
		}
		return $attributes;
	}

	private function cart_variation_attributes( $variation, $posted_attributes ) {
		$attributes = is_array( $posted_attributes ) ? $posted_attributes : array();
		if ( ! $variation || ! is_a( $variation, 'WC_Product_Variation' ) ) {
			return $attributes;
		}
		foreach ( $variation->get_attributes() as $name => $value ) {
			if ( '' === (string) $value ) {
				continue;
			}
			$key = 0 === strpos( (string) $name, 'attribute_' ) ? (string) $name : 'attribute_' . sanitize_title( (string) $name );
			if ( empty( $attributes[ $key ] ) ) {
				$attributes[ $key ] = (string) $value;
			}
		}
		return $attributes;
	}

	public function add_to_cart() {
		$this->verify_nonce();
		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id  = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		$variation_att = $this->posted_variation_attributes();
		if ( ! $product_id ) {
			wp_send_json_error( array( 'message' => __( 'Missing product.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
		}
		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			wp_send_json_error( array( 'message' => __( 'Product not found.', 'etryon-virtual-try-on' ) ) );
		}
		$variation = null;
		if ( $product->is_type( 'variable' ) ) {
			if ( ! $variation_id ) {
				wp_send_json_success( array( 'added' => false, 'need_variant' => true ) );
			}
			$variation = wc_get_product( $variation_id );
			if ( ! $variation || $variation->get_parent_id() != $product_id ) {
				wp_send_json_error( array( 'message' => __( 'Invalid variation.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
			}
			$variation_att = $this->cart_variation_attributes( $variation, $variation_att );
		}
		$cart_product  = ! empty( $variation ) ? $variation : $product;
		$display_price = (float) wc_get_price_to_display( $cart_product );
		$cart_item_key = WC()->cart->add_to_cart( $product_id, 1, $variation_id, $variation_att );
		if ( $cart_item_key ) {
			wp_send_json_success(
				array(
					'added'    => true,
					'amount'   => $display_price,
					'currency' => get_woocommerce_currency(),
				)
			);
		}
		wp_send_json_error( array( 'message' => __( 'Could not add to cart.', 'etryon-virtual-try-on' ) ) );
	}

	public function apply_coupon() {
		$this->verify_nonce();
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			wp_send_json_error( array( 'message' => __( 'Cart is not available.', 'etryon-virtual-try-on' ) ) );
		}
		if ( function_exists( 'wc_clear_notices' ) ) {
			wc_clear_notices();
		}
		$configured = trim( (string) get_option( 'etryon_post_tryon_offer_code', '' ) );
		$enabled    = (int) get_option( 'etryon_post_tryon_offer_enabled', 0 );
		$posted     = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';
		if ( ! $enabled || '' === $configured || strcasecmp( $configured, $posted ) !== 0 ) {
			wp_send_json_error( array( 'message' => __( 'Offer is not available.', 'etryon-virtual-try-on' ) ) );
		}

		$added_to_cart = false;
		$added_amount  = 0.0;
		$currency      = get_woocommerce_currency();
		$product_id    = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id  = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		$variation_att = $this->posted_variation_attributes();
		if ( 0 === WC()->cart->get_cart_contents_count() && $product_id ) {
			$product = wc_get_product( $product_id );
			if ( ! $product ) {
				wp_send_json_error( array( 'message' => __( 'Product not found.', 'etryon-virtual-try-on' ) ) );
			}
			$variation = null;
			if ( $product->is_type( 'variable' ) ) {
				if ( ! $variation_id ) {
					wp_send_json_error( array( 'message' => __( 'Please select a variant on the product page, then apply the offer.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
				}
				$variation = wc_get_product( $variation_id );
				if ( ! $variation || (int) $variation->get_parent_id() !== $product_id ) {
					wp_send_json_error( array( 'message' => __( 'Invalid variation.', 'etryon-virtual-try-on' ), 'need_variant' => true ) );
				}
				$variation_att = $this->cart_variation_attributes( $variation, $variation_att );
			}
			$cart_product  = ! empty( $variation ) ? $variation : $product;
			$added_amount  = (float) wc_get_price_to_display( $cart_product );
			$cart_item_key = WC()->cart->add_to_cart( $product_id, 1, $variation_id, $variation_att );
			if ( ! $cart_item_key ) {
				$message = function_exists( 'wc_print_notices' ) ? wp_strip_all_tags( wc_print_notices( true ) ) : '';
				wp_send_json_error( array( 'message' => $message ? $message : __( 'Could not add this item to cart.', 'etryon-virtual-try-on' ) ) );
			}
			$added_to_cart = true;
		}

		$coupon_code = wc_format_coupon_code( $configured );
		if ( WC()->cart->has_discount( $coupon_code ) ) {
			wp_send_json_success( array( 'applied' => true, 'added_to_cart' => $added_to_cart, 'amount' => $added_amount, 'currency' => $currency, 'message' => __( 'Offer applied.', 'etryon-virtual-try-on' ) ) );
		}
		if ( WC()->cart->apply_coupon( $coupon_code ) ) {
			WC()->cart->calculate_totals();
			wp_send_json_success( array( 'applied' => true, 'added_to_cart' => $added_to_cart, 'amount' => $added_amount, 'currency' => $currency, 'message' => __( 'Offer applied.', 'etryon-virtual-try-on' ) ) );
		}
		$message = function_exists( 'wc_print_notices' ) ? wp_strip_all_tags( wc_print_notices( true ) ) : '';
		wp_send_json_error( array( 'message' => $message ? $message : __( 'Could not apply this offer. Please make sure the coupon exists in WooCommerce and is valid for this product.', 'etryon-virtual-try-on' ) ) );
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
	 * Verify the uploaded file contains an allowed image, independent of its name.
	 *
	 * @param array $file $_FILES item.
	 * @return string Validated MIME type, or an empty string.
	 */
	private function validate_uploaded_image_mime( $file ) {
		if ( empty( $file['tmp_name'] ) || ! is_readable( $file['tmp_name'] ) ) {
			return '';
		}
		$mime = wp_get_image_mime( $file['tmp_name'] );
		if ( ! $mime || ! $this->is_allowed_garment_mime( $mime ) ) {
			return '';
		}
		return (string) $mime;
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
		$validated_mime = $this->validate_uploaded_image_mime( $file );
		if ( '' === $validated_mime ) {
			wp_send_json_error( array( 'message' => __( 'File type not allowed.', 'etryon-virtual-try-on' ) ) );
		}
		$file['type'] = $validated_mime;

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

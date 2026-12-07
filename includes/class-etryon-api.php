<?php
/**
 * Encapsulates etryon official API calls. All requests from server-side only; API key never exposed to front-end.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Api {
	public function submit_merchant_feedback( $payload ) {
		return $this->request( 'POST', 'v1/wordpress/feedback', $payload, '', 45 );
	}

	/** Generate a server-side shopping guide for a completed try-on. */
	public function get_style_verdict( $payload ) {
		$response = $this->request( 'POST', 'v1/wordpress/style_verdict', $payload, '', 45 );
		if ( 200 !== $response['code'] || empty( $response['body']['style_verdict'] ) || ! is_array( $response['body']['style_verdict'] ) ) {
			$details = isset( $response['body']['error']['details'] ) && is_array( $response['body']['error']['details'] ) ? $response['body']['error']['details'] : array();
			$diagnostic = isset( $details['diagnostic'] ) ? sanitize_text_field( (string) $details['diagnostic'] ) : '';
			if ( '' !== $diagnostic ) {
				error_log( sprintf( '[Etryon] AI Shopping Guide unavailable (HTTP %d): %s', (int) $response['code'], $diagnostic ) );
			}
			return array(
				'error'      => __( 'AI shopping guide is temporarily unavailable.', 'etryon-virtual-try-on' ),
				'diagnostic' => $diagnostic,
			);
		}
		return array( 'style_verdict' => $response['body']['style_verdict'] );
	}

	/**
	 * Base URL for etryon API router function.
	 *
	 * Example: https://api.etryon.ai/functions/v1/api
	 * Can be overridden via `etryon_api_base_url` filter or constant.
	 *
	 * @var string
	 */
	protected $base_url = 'https://api.etryon.ai/functions/v1/api';

	protected function is_retryable_http_error( $response, $code, $body ) {
		if ( is_wp_error( $response ) ) {
			$msg = strtolower( (string) $response->get_error_message() );
			$retry_signals = array(
				'timed out',
				'timeout',
				'connection reset',
				'connection refused',
				'could not resolve host',
				'no route to host',
				'temporary failure',
			);
			foreach ( $retry_signals as $signal ) {
				if ( false !== strpos( $msg, $signal ) ) {
					return true;
				}
			}
			return true;
		}

		if ( in_array( (int) $code, array( 408, 425, 429, 500, 502, 503, 504 ), true ) ) {
			return true;
		}

		if ( is_array( $body ) ) {
			$error_msg = isset( $body['error']['message'] ) ? strtolower( (string) $body['error']['message'] ) : '';
			$error_code = isset( $body['error']['code'] ) ? strtolower( (string) $body['error']['code'] ) : '';
			if ( false !== strpos( $error_msg, 'timeout' ) || false !== strpos( $error_msg, 'temporar' ) ) {
				return true;
			}
			if ( in_array( $error_code, array( 'timeout', 'temporarily_unavailable', 'rate_limited' ), true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Normalize a domain or URL to a lowercase host without www.
	 *
	 * @param string $input Domain or URL.
	 * @return string
	 */
	public static function normalize_domain_host( $input ) {
		$input = trim( (string) $input );
		if ( $input === '' ) {
			return '';
		}
		$input = preg_replace( '#\s+#', '', $input );
		if ( strpos( $input, '://' ) === false ) {
			$input = 'https://' . $input;
		}
		$host = (string) wp_parse_url( $input, PHP_URL_HOST );
		$host = strtolower( trim( $host ) );
		$host = preg_replace( '#^www\.#', '', $host );
		return $host;
	}

	/**
	 * Whether a normalized host is allowed for domain binding.
	 *
	 * @param string $host Normalized host.
	 * @return bool
	 */
	public static function is_valid_domain_host( $host ) {
		$host = strtolower( trim( (string) $host ) );
		if ( $host === '' || strlen( $host ) > 253 ) {
			return false;
		}
		if ( $host === 'localhost' ) {
			return true;
		}
		return (bool) preg_match( '/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/', $host );
	}

	/**
	 * Get stored API key.
	 *
	 * @return string
	 */
	public function get_api_key() {
		return (string) get_option( 'etryon_api_key', '' );
	}

	/**
	 * Validate API key and optionally return account summary.
	 *
	 * @return array{ valid: bool, error?: string, email?: string, plan?: string, plan_id?: string, billing_cycle?: string, unit_amount_usd?: float }
	 */
	public function validate_key() {
		return $this->validate_key_value( $this->get_api_key() );
	}

	/**
	 * Validate a specific API key (without saving it).
	 *
	 * @param string $key API key to validate.
	 * @return array{ valid: bool, error?: string, email?: string, plan?: string, plan_id?: string, billing_cycle?: string, unit_amount_usd?: float }
	 */
	public function validate_key_value( $key ) {
		$key = (string) $key;
		$key = trim( $key );
		if ( $key === '' ) {
			return array( 'valid' => false, 'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ) );
		}

		$response = $this->request( 'GET', 'v1/account', array(), $key );
		if ( 200 !== $response['code'] || empty( $response['body']['account'] ) ) {
			$error_msg = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to validate API key.', 'etryon-virtual-try-on' );
			return array(
				'valid' => false,
				'error' => $error_msg,
			);
		}

		$account = $response['body']['account'];
		return $this->account_validation_result( $account );
	}

	/**
	 * Normalize the account payload returned by the API.
	 *
	 * @param array $account Account response.
	 * @return array{ valid: bool, email: string, plan: string, plan_id: string, billing_cycle: string, unit_amount_usd: float }
	 */
	private function account_validation_result( $account ) {
		return array(
			'valid'           => true,
			'email'           => isset( $account['email'] ) ? (string) $account['email'] : '',
			'plan'            => isset( $account['plan_name'] ) ? (string) $account['plan_name'] : '',
			'plan_id'         => isset( $account['plan_id'] ) ? (string) $account['plan_id'] : '',
			'billing_cycle'   => isset( $account['billing_cycle'] ) ? (string) $account['billing_cycle'] : '',
			'unit_amount_usd' => isset( $account['unit_amount_usd'] ) ? (float) $account['unit_amount_usd'] : 0.0,
		);
	}

	/**
	 * Get account/try-ons info for dashboard.
	 *
	 * @return array{ subscription_remaining?: int, extra_remaining?: int, plan?: string, period_end?: string, billing_cycle?: string, unit_amount_usd?: float, error?: string }
	 */
	public function get_credits() {
		$key = $this->get_api_key();
		if ( empty( $key ) ) {
			return array( 'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ) );
		}

		$response = $this->request( 'GET', 'v1/credits' );
		if ( 200 !== $response['code'] || empty( $response['body'] ) ) {
			$error_msg = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to load try-ons.', 'etryon-virtual-try-on' );
			return array( 'error' => $error_msg );
		}

		$body = $response['body'];

		$plan_name = '';
		$billing_cycle = '';
		$unit_amount_usd = 0.0;
		$account   = $this->validate_key();
		if ( ! empty( $account['valid'] ) && ! empty( $account['plan'] ) ) {
			$plan_name = (string) $account['plan'];
		}
		if ( ! empty( $account['valid'] ) ) {
			$billing_cycle = isset( $account['billing_cycle'] ) ? (string) $account['billing_cycle'] : '';
			$unit_amount_usd = isset( $account['unit_amount_usd'] ) ? (float) $account['unit_amount_usd'] : 0.0;
		}

		return array(
			'subscription_remaining' => isset( $body['subscription_remaining'] ) ? (int) $body['subscription_remaining'] : 0,
			'extra_remaining'        => isset( $body['extra_remaining'] ) ? (int) $body['extra_remaining'] : 0,
			'period_end'             => isset( $body['subscription_period_end'] ) ? (string) $body['subscription_period_end'] : '',
			'plan'                   => $plan_name,
			'billing_cycle'          => $billing_cycle,
			'unit_amount_usd'        => $unit_amount_usd,
		);
	}

	/**
	 * Create try-on task.
	 *
	 * @param array $params Keys: user_photo_url, garment_url or garment_image_url, product_title, variant_title, aspect_ratio, background, beauty_enabled, client_request_id (optional).
	 * @return array{ task_id?: string, error?: string }
	 */
	public function create_task( $params ) {
		$key = $this->get_api_key();
		if ( empty( $key ) ) {
			return array( 'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ) );
		}

		$user_photo_url = isset( $params['user_photo_url'] ) ? (string) $params['user_photo_url'] : '';
		$garment_url    = isset( $params['garment_url'] ) ? (string) $params['garment_url'] : '';
		if ( empty( $garment_url ) && ! empty( $params['garment_image_url'] ) ) {
			$garment_url = (string) $params['garment_image_url'];
		}

		if ( empty( $user_photo_url ) || empty( $garment_url ) ) {
			return array( 'error' => __( 'Missing user photo or garment image URL.', 'etryon-virtual-try-on' ) );
		}

		$body = array(
			'user_photo_url'    => $user_photo_url,
			'garment_url'       => $garment_url,
			'product_title'     => isset( $params['product_title'] ) ? sanitize_text_field( (string) $params['product_title'] ) : '',
			'variant_title'     => isset( $params['variant_title'] ) ? sanitize_text_field( (string) $params['variant_title'] ) : '',
			'aspect_ratio'      => isset( $params['aspect_ratio'] ) ? (string) $params['aspect_ratio'] : 'auto',
			'background'        => $this->normalize_background_key( isset( $params['background'] ) ? (string) $params['background'] : 'none' ),
			'beauty_enabled'    => ! empty( $params['beauty_enabled'] ),
			'source'            => 'wordpress_plugin',
			'client_request_id' => isset( $params['client_request_id'] ) && $params['client_request_id'] ? (string) $params['client_request_id'] : wp_generate_uuid4(),
			'defer_billing'     => ! empty( $params['defer_billing'] ),
		);

		$create_timeout = (int) apply_filters( 'etryon_api_create_task_timeout_seconds', 180 );
		if ( $create_timeout < 60 ) {
			$create_timeout = 60;
		}
		if ( $create_timeout > 300 ) {
			$create_timeout = 300;
		}
		$response = $this->request( 'POST', 'v1/tasks', $body, '', $create_timeout );
		if ( ! in_array( $response['code'], array( 200, 201 ), true ) || empty( $response['body']['task_id'] ) ) {
			$error_code = isset( $response['body']['error']['code'] ) ? (string) $response['body']['error']['code'] : '';
			$error_msg  = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to create try-on task.', 'etryon-virtual-try-on' );

			if ( $error_code === 'insufficient_credits' ) {
				$error_msg = __( 'Try-on is temporarily unavailable. Please try again later.', 'etryon-virtual-try-on' );
			}

			return array( 'error' => $error_msg );
		}

		$result_url = '';
		if ( isset( $response['body']['result']['preview_url'] ) ) {
			$result_url = (string) $response['body']['result']['preview_url'];
		}

		return array(
			'task_id'           => (string) $response['body']['task_id'],
			'client_request_id' => isset( $response['body']['client_request_id'] ) ? (string) $response['body']['client_request_id'] : $body['client_request_id'],
			'status'            => isset( $response['body']['status'] ) ? (string) $response['body']['status'] : 'pending',
			'result_url'        => $result_url,
			'generation_seconds' => isset( $response['body']['generation_seconds'] ) ? max( 0, (int) $response['body']['generation_seconds'] ) : null,
		);
	}

	/**
	 * Confirm billing for a deferred try-on (charges API credits once).
	 *
	 * @param string $client_request_id Client request id from create_task.
	 * @return array{ ok?: bool, error?: string }
	 */
	public function confirm_billing( $client_request_id ) {
		$key = $this->get_api_key();
		if ( empty( $key ) ) {
			return array( 'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ) );
		}
		$client_request_id = trim( (string) $client_request_id );
		if ( '' === $client_request_id ) {
			return array( 'error' => __( 'Missing client request id.', 'etryon-virtual-try-on' ) );
		}
		$response = $this->request(
			'POST',
			'v1/tasks/confirm_billing',
			array( 'client_request_id' => $client_request_id )
		);
		if ( 200 !== $response['code'] || empty( $response['body']['ok'] ) ) {
			$error_code = isset( $response['body']['error']['code'] ) ? (string) $response['body']['error']['code'] : '';
			$error_msg  = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to confirm try-on billing.', 'etryon-virtual-try-on' );
			if ( 'insufficient_credits' === $error_code ) {
				$error_msg = __( 'Try-on is temporarily unavailable. Please try again later.', 'etryon-virtual-try-on' );
			}
			return array( 'error' => $error_msg );
		}
		return array( 'ok' => true );
	}

	/**
	 * Normalize background key from legacy plugin options to etryon API keys.
	 *
	 * @param string $key Background key from wp_options.
	 * @return string Normalized background key for etryon API.
	 */
	protected function normalize_background_key( $key ) {
		$key = sanitize_key( strtolower( trim( (string) $key ) ) );
		$map = array(
			'keep'                         => 'studio_look',
			'original'                     => 'studio_look',
			'none'                         => 'studio_look',
			'garment'                      => 'studio_look',
			'product'                      => 'studio_look',
			'hotel'                        => 'date_night',
			'beach'                        => 'vacation_mood',
			'sunny_tropical_beach'         => 'vacation_mood',
			'infinite_pool_sunset_soiree'  => 'vacation_mood',
			'sunny_urban_terrace'          => 'city_outing',
			'urban_casual_street'          => 'city_outing',
			'serene_country_garden'        => 'outdoor_escape',
			'minimalist_modern_living'     => 'cozy_home',
			'cozy_classical_study'         => 'cozy_home',
			'penthouse_executive_lounge'   => 'date_night',
		);
		if ( isset( $map[ $key ] ) ) {
			return $map[ $key ];
		}
		return '' !== $key ? $key : 'studio_look';
	}

	/**
	 * Get task status and result.
	 *
	 * @param string $task_id Task ID from create_task.
	 * @return array{ status: string, result_url?: string, error_message?: string }
	 */
	public function get_task_status( $task_id ) {
		$key = $this->get_api_key();
		if ( empty( $key ) || empty( $task_id ) ) {
			return array( 'status' => 'failed', 'error_message' => __( 'Invalid request.', 'etryon-virtual-try-on' ) );
		}

		$response = $this->request( 'GET', 'v1/tasks/' . rawurlencode( $task_id ) );
		if ( 200 !== $response['code'] || empty( $response['body']['status'] ) ) {
			$error_msg = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to query task status.', 'etryon-virtual-try-on' );
			if ( 404 === (int) $response['code'] || false !== stripos( $error_msg, 'not found' ) ) {
				return array(
					'status'        => 'pending',
					'result_url'    => '',
					'error_message' => '',
				);
			}
			return array(
				'status'        => 'failed',
				'error_message' => $error_msg,
			);
		}

		$body = $response['body'];
		$status = (string) $body['status'];
		$result_url = '';
		if ( isset( $body['result']['preview_url'] ) ) {
			$result_url = (string) $body['result']['preview_url'];
		}

		return array(
			'status'        => $status,
			'result_url'    => $result_url,
			'error_message' => isset( $body['error']['message'] ) ? (string) $body['error']['message'] : '',
			'generation_seconds' => isset( $body['generation_seconds'] ) ? max( 0, (int) $body['generation_seconds'] ) : null,
		);
	}

	/**
	 * Fetch available backgrounds metadata from etryon for settings UI.
	 *
	 * @return array{ items: array<int,array{ key:string, name_zh:string, name_en:string, preview_image_url:?string }>, error?: string }
	 */
	public function get_backgrounds() {
		$response = $this->request( 'GET', 'v1/backgrounds' );
		if ( 200 !== $response['code'] || empty( $response['body']['items'] ) || ! is_array( $response['body']['items'] ) ) {
			$error_msg = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to load backgrounds.', 'etryon-virtual-try-on' );
			return array(
				'items' => array(),
				'error' => $error_msg,
			);
		}
		return array(
			'items' => $response['body']['items'],
		);
	}

	/**
	 * Get current site domain for etryon API (whitelist check). Uses bound domain when set.
	 *
	 * @return string
	 */
	public function get_site_domain() {
		$bound = trim( (string) get_option( 'etryon_bound_domain', '' ) );
		if ( $bound !== '' ) {
			return self::normalize_domain_host( $bound );
		}
		$host = (string) wp_parse_url( site_url(), PHP_URL_HOST );
		return self::normalize_domain_host( $host );
	}

	/**
	 * Bind or clear the API key domain allowlist on Etryon.
	 *
	 * @param string $domain Normalized domain, or empty string to clear.
	 * @return array{ ok: bool, error?: string, domain?: string|null }
	 */
	public function bind_domain( $domain ) {
		$key = $this->get_api_key();
		if ( empty( $key ) ) {
			return array(
				'ok'    => false,
				'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ),
			);
		}

		$domain = self::normalize_domain_host( $domain );
		if ( $domain !== '' && ! self::is_valid_domain_host( $domain ) ) {
			return array(
				'ok'    => false,
				'error' => __( 'Invalid domain.', 'etryon-virtual-try-on' ),
			);
		}
		$response = $this->request(
			'POST',
			'v1/bind_domain',
			array( 'domain' => $domain ),
			'',
			0,
			$domain
		);

		if ( 200 !== $response['code'] || empty( $response['body']['ok'] ) ) {
			$error_msg = isset( $response['body']['error']['message'] )
				? (string) $response['body']['error']['message']
				: __( 'Failed to bind domain.', 'etryon-virtual-try-on' );
			return array(
				'ok'    => false,
				'error' => $error_msg,
			);
		}

		return array(
			'ok'     => true,
			'domain' => isset( $response['body']['domain'] ) ? $response['body']['domain'] : $domain,
		);
	}

	/**
	 * Make HTTP request with API key in header. Sends X-Site-Domain so etryon can validate against site whitelist.
	 *
	 * @param string      $method GET or POST.
	 * @param string      $path Path relative to base_url (no leading slash).
	 * @param array       $body Optional JSON body for POST.
	 * @param string      $key_override Optional API key override.
	 * @param int         $timeout_override Optional timeout seconds.
	 * @param string|null $site_domain_override Optional X-Site-Domain header override.
	 * @return array{ code: int, body: array|null }
	 */
	protected function request( $method, $path, $body = array(), $key_override = '', $timeout_override = 0, $site_domain_override = null ) {
		$base = apply_filters( 'etryon_api_base_url', $this->base_url );
		$url  = rtrim( $base, '/' ) . '/' . ltrim( $path, '/' );
		$key  = $key_override !== '' ? (string) $key_override : $this->get_api_key();
		$timeout_seconds = (int) $timeout_override;
		if ( $timeout_seconds < 10 ) {
			$timeout_seconds = (int) apply_filters( 'etryon_api_timeout_seconds', 60 );
		}
		if ( $timeout_seconds < 10 ) {
			$timeout_seconds = 10;
		}
		$max_retries = (int) apply_filters( 'etryon_api_max_retries', 2 );
		if ( $max_retries < 0 ) {
			$max_retries = 0;
		}
		if ( $max_retries > 4 ) {
			$max_retries = 4;
		}
		$headers = array(
			'Authorization'  => 'Bearer ' . $key,
			'Content-Type'   => 'application/json',
			'X-Site-Domain'  => null !== $site_domain_override
				? self::normalize_domain_host( $site_domain_override )
				: $this->get_site_domain(),
			'X-Source'       => 'wordpress_plugin',
		);
		$args = array(
			'method'  => $method,
			'headers' => $headers,
			'timeout' => $timeout_seconds,
		);
		if ( ! empty( $body ) && $method === 'POST' ) {
			$args['body'] = wp_json_encode( $body );
		}

		$response = null;
		$code = 0;
		$decoded = null;
		for ( $attempt = 0; $attempt <= $max_retries; $attempt++ ) {
			$response = wp_remote_request( $url, $args );
			if ( is_wp_error( $response ) ) {
				$code = 0;
				$decoded = array(
					'error' => array(
						'code'    => 'http_request_failed',
						'message' => $response->get_error_message(),
					),
				);
			} else {
				$code = (int) wp_remote_retrieve_response_code( $response );
				$body_raw = wp_remote_retrieve_body( $response );
				$body_data = json_decode( $body_raw, true );
				$decoded = is_array( $body_data ) ? $body_data : null;
			}

			if ( $attempt >= $max_retries || ! $this->is_retryable_http_error( $response, $code, $decoded ) ) {
				break;
			}

			$backoff_ms = 300 * ( 1 << $attempt );
			usleep( $backoff_ms * 1000 );
		}

		return array( 'code' => $code, 'body' => $decoded );
	}

	/**
	 * Upload shopper photo to Etryon storage (Supabase) via API.
	 *
	 * @param string $file_path   Local temp file path.
	 * @param string $filename    Original filename.
	 * @param string $mime_type   MIME type.
	 * @param string $session_id  Storefront session id.
	 * @return array{ url?: string, session_id?: string, error?: string }
	 */
	public function upload_photo_file( $file_path, $filename, $mime_type, $session_id ) {
		$payload = array(
			'session_id'     => (string) $session_id,
			'content_type'   => $mime_type ? (string) $mime_type : 'image/jpeg',
		);
		$result = $this->upload_file_request(
			$file_path,
			'v1/wordpress/upload_photo',
			$payload,
			__( 'Upload failed.', 'etryon-virtual-try-on' ),
			__( 'Upload failed.', 'etryon-virtual-try-on' )
		);
		if ( isset( $result['error'] ) ) {
			return $result;
		}
		$decoded = $result['body'];
		if ( empty( $decoded['url'] ) ) {
			$error_msg = isset( $decoded['error']['message'] ) ? (string) $decoded['error']['message'] : __( 'Upload failed.', 'etryon-virtual-try-on' );
			return array( 'error' => $error_msg );
		}

		return array(
			'url'        => (string) $decoded['url'],
			'session_id' => isset( $decoded['session_id'] ) ? (string) $decoded['session_id'] : (string) $session_id,
		);
	}

	/**
	 * Upload product garment image to Etryon storage (Supabase) via API.
	 *
	 * @param string $file_path    Local file path.
	 * @param string $filename     Original filename.
	 * @param string $mime_type    MIME type.
	 * @param int    $product_id   WooCommerce product ID.
	 * @param int    $variation_id WooCommerce variation ID (0 if none).
	 * @return array{ url?: string, error?: string }
	 */
	public function upload_garment_file( $file_path, $filename, $mime_type, $product_id, $variation_id = 0 ) {
		$payload = array(
			'product_id'   => max( 0, (int) $product_id ),
			'variation_id' => max( 0, (int) $variation_id ),
			'content_type' => $mime_type ? (string) $mime_type : 'image/jpeg',
		);
		$result = $this->upload_file_request(
			$file_path,
			'v1/wordpress/upload_garment',
			$payload,
			__( 'Garment image not found.', 'etryon-virtual-try-on' ),
			__( 'Garment upload failed.', 'etryon-virtual-try-on' )
		);
		if ( isset( $result['error'] ) ) {
			return $result;
		}
		$decoded = $result['body'];
		if ( empty( $decoded['url'] ) ) {
			$error_msg = isset( $decoded['error']['message'] ) ? (string) $decoded['error']['message'] : __( 'Garment upload failed.', 'etryon-virtual-try-on' );
			return array( 'error' => $error_msg );
		}

		return array( 'url' => (string) $decoded['url'] );
	}

	/**
	 * Send a local image to an Etryon upload endpoint.
	 *
	 * @param string $file_path    Local file path.
	 * @param string $route        API route without a leading slash.
	 * @param array  $payload      Endpoint-specific fields.
	 * @param string $file_error   Error returned when the file cannot be read.
	 * @param string $upload_error Error returned when the endpoint rejects the upload.
	 * @return array{ body?: array, error?: string }
	 */
	private function upload_file_request( $file_path, $route, $payload, $file_error, $upload_error ) {
		$key = $this->get_api_key();
		if ( empty( $key ) ) {
			return array( 'error' => __( 'API key is not set.', 'etryon-virtual-try-on' ) );
		}
		if ( ! is_readable( $file_path ) ) {
			return array( 'error' => $file_error );
		}

		$file_data = file_get_contents( $file_path );
		if ( false === $file_data ) {
			return array( 'error' => $file_error );
		}

		$base = apply_filters( 'etryon_api_base_url', $this->base_url );
		$url  = rtrim( $base, '/' ) . '/' . ltrim( $route, '/' );
		$timeout_seconds = max( 15, (int) apply_filters( 'etryon_api_upload_timeout_seconds', 90 ) );
		$payload['content_base64'] = base64_encode( $file_data );

		// JSON + base64: multipart is not reliably parsed by Supabase Edge Functions.
		$response = wp_remote_post(
			$url,
			array(
				'method'  => 'POST',
				'headers' => array(
					'Authorization' => 'Bearer ' . $key,
					'Content-Type'  => 'application/json; charset=utf-8',
					'X-Site-Domain' => $this->get_site_domain(),
					'X-Source'      => 'wordpress_plugin',
				),
				'body'    => wp_json_encode( $payload ),
				'timeout' => $timeout_seconds,
			)
		);

		if ( is_wp_error( $response ) ) {
			return array( 'error' => $response->get_error_message() );
		}

		$code    = (int) wp_remote_retrieve_response_code( $response );
		$decoded = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( ! is_array( $decoded ) ) {
			$decoded = array();
		}
		if ( $code < 200 || $code >= 300 ) {
			$error_msg = isset( $decoded['error']['message'] ) ? (string) $decoded['error']['message'] : $upload_error;
			return array( 'error' => $error_msg );
		}

		return array( 'body' => $decoded );
	}

	/**
	 * Recent uploaded photos for a session (stored on Etryon).
	 *
	 * @param string $session_id Session id.
	 * @return array{ items?: array<int, array<string, string>>, error?: string }
	 */
	public function get_recent_uploads( $session_id ) {
		$response = $this->request(
			'POST',
			'v1/wordpress/recent_uploads',
			array(
				'session_id' => (string) $session_id,
			)
		);
		if ( ! in_array( $response['code'], array( 200, 201 ), true ) ) {
			$error_msg = isset( $response['body']['error']['message'] ) ? (string) $response['body']['error']['message'] : __( 'Failed to load recent uploads.', 'etryon-virtual-try-on' );
			return array( 'error' => $error_msg );
		}
		$items = isset( $response['body']['items'] ) && is_array( $response['body']['items'] ) ? $response['body']['items'] : array();
		return array( 'items' => $items );
	}
}

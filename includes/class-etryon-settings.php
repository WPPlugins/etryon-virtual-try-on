<?php
/**
 * Settings pages: generation, text & styles, images & storage. Saves to wp_options.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Settings {

	private static $instance = null;
	private const TS_TABS = array( 'button', 'general', 'home', 'upload', 'generating', 'result', 'history' );
	private const DEFAULT_BACKGROUND_KEY = 'studio_look';
	private $background_options_data_cache = null;
	private $allowed_background_keys_cache = null;

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_init', array( $this, 'handle_save' ) );
	}

	public function sanitize_toggle( $value ) {
		return $value ? '1' : '0';
	}

	public function sanitize_id_list( $value ) {
		if ( ! is_array( $value ) ) {
			return array();
		}
		return array_values(
			array_filter(
				array_map( 'absint', $value )
			)
		);
	}

	public function sanitize_scope( $value ) {
		$value = sanitize_text_field( $value );
		return in_array( $value, array( 'all', 'category', 'product' ), true ) ? $value : 'all';
	}

	/**
	 * @param string $key Raw background key.
	 * @return string|null Allowed key, or null when empty/invalid.
	 */
	private function sanitize_background_key( $key ) {
		$key = sanitize_text_field( (string) $key );
		if ( '' === $key ) {
			return null;
		}
		$key = $this->map_legacy_background_key( $key );
		$allowed = $this->get_allowed_background_keys();
		return in_array( $key, $allowed, true ) ? $key : null;
	}

	/**
	 * @param string $key Raw background key (legacy single-option storage).
	 * @return string
	 */
	private function normalize_background_key( $key ) {
		$sanitized = $this->sanitize_background_key( $key );
		return null !== $sanitized ? $sanitized : self::DEFAULT_BACKGROUND_KEY;
	}

	/**
	 * @param string $key Raw background key.
	 * @return string
	 */
	private function map_legacy_background_key( $key ) {
		$key = sanitize_key( strtolower( trim( (string) $key ) ) );
		$legacy_to_bg_key = array(
			'keep'                         => self::DEFAULT_BACKGROUND_KEY,
			'original'                     => self::DEFAULT_BACKGROUND_KEY,
			'none'                         => self::DEFAULT_BACKGROUND_KEY,
			'garment'                      => self::DEFAULT_BACKGROUND_KEY,
			'product'                      => self::DEFAULT_BACKGROUND_KEY,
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
		return isset( $legacy_to_bg_key[ $key ] ) ? $legacy_to_bg_key[ $key ] : $key;
	}

	/**
	 * Saved background keys for generation (multi-select); falls back to legacy single option when unset.
	 *
	 * @return string[]
	 */
	public function get_background_keys_for_generation() {
		$raw = get_option( 'etryon_vip_background_keys', null );
		$is_empty = null === $raw
			|| ( is_array( $raw ) && empty( $raw ) )
			|| ( is_string( $raw ) && '' === trim( $raw ) );
		if ( $is_empty ) {
			$legacy = get_option( 'etryon_background', self::DEFAULT_BACKGROUND_KEY );
			return array( $this->normalize_background_key( $legacy ) );
		}
		return $this->sanitize_background_vip_keys( $raw );
	}

	/**
	 * Pick one saved background key for task generation without remote API calls.
	 *
	 * @return string
	 */
	public function pick_background_key_for_generation( $product_id = 0 ) {
		$product_id = absint( $product_id );
		if ( $product_id ) {
			$product_rules = $this->sanitize_background_rule_map( get_option( 'etryon_background_product_rules', array() ) );
			if ( isset( $product_rules[ (string) $product_id ] ) ) {
				return $this->pick_from_background_keys( $product_rules[ (string) $product_id ] );
			}

			$category_rules = $this->sanitize_background_rule_map( get_option( 'etryon_background_category_rules', array() ) );
			if ( ! empty( $category_rules ) ) {
				$category_ids = $this->get_product_category_ids_for_background_rules( $product_id );
				foreach ( $category_rules as $category_id => $keys ) {
					if ( in_array( (int) $category_id, $category_ids, true ) ) {
						return $this->pick_from_background_keys( $keys );
					}
				}
			}
		}

		$raw  = get_option( 'etryon_vip_background_keys', null );
		$keys = array();
		if ( is_array( $raw ) ) {
			foreach ( $raw as $value ) {
				$value = trim( (string) $value );
				if ( '' !== $value ) {
					$key = $this->sanitize_background_key( $value );
					if ( null !== $key ) {
						$keys[] = $key;
					}
				}
			}
		} elseif ( is_string( $raw ) && '' !== trim( $raw ) ) {
			$key = $this->sanitize_background_key( trim( $raw ) );
			if ( null !== $key ) {
				$keys[] = $key;
			}
		}
		if ( empty( $keys ) ) {
			$legacy = trim( (string) get_option( 'etryon_background', self::DEFAULT_BACKGROUND_KEY ) );
			return $this->normalize_background_key( '' !== $legacy ? $legacy : self::DEFAULT_BACKGROUND_KEY );
		}
		$keys = array_values( array_unique( $keys ) );
		if ( 1 === count( $keys ) ) {
			return $keys[0];
		}
		return $keys[ array_rand( $keys ) ];
	}

	public function sanitize_beauty_enabled( $value ) {
		return $this->sanitize_toggle( $value );
	}

	public function sanitize_tryon_btn_position( $value ) {
		$value = sanitize_text_field( (string) $value );
		$allowed = array( 'below_title', 'below_price', 'below_excerpt', 'above_add_to_cart', 'below_add_to_cart', 'below_meta', 'bottom_summary' );
		return in_array( $value, $allowed, true ) ? $value : 'above_add_to_cart';
	}

	public function sanitize_tryon_btn_mobile_width( $value ) {
		$value = sanitize_text_field( (string) $value );
		$allowed = array( 'auto', 'full' );
		return in_array( $value, $allowed, true ) ? $value : 'auto';
	}

	public function sanitize_background_vip_keys( $value ) {
		if ( ! is_array( $value ) ) {
			$value = array( $value );
		}
		$out = array();
		foreach ( $value as $v ) {
			$key = $this->sanitize_background_key( (string) $v );
			if ( null !== $key ) {
				$out[] = $key;
			}
		}
		$out = array_values( array_unique( $out ) );
		if ( empty( $out ) ) {
			return array( self::DEFAULT_BACKGROUND_KEY );
		}
		return $out;
	}

	public function sanitize_background_rule_map( $value ) {
		if ( ! is_array( $value ) ) {
			return array();
		}
		$out = array();
		foreach ( $value as $raw_id => $keys ) {
			$id = absint( $raw_id );
			if ( ! $id ) {
				continue;
			}
			if ( ! is_array( $keys ) ) {
				$keys = array( $keys );
			}
			$sanitized = array();
			foreach ( $keys as $key ) {
				$key = $this->sanitize_background_key( (string) $key );
				if ( null !== $key ) {
					$sanitized[] = $key;
				}
			}
			$sanitized = array_values( array_unique( $sanitized ) );
			if ( ! empty( $sanitized ) ) {
				$out[ (string) $id ] = $sanitized;
			}
		}
		return $out;
	}

	private function pick_from_background_keys( $keys ) {
		$keys = $this->sanitize_background_vip_keys( $keys );
		if ( 1 === count( $keys ) ) {
			return $keys[0];
		}
		return $keys[ array_rand( $keys ) ];
	}

	private function get_product_category_ids_for_background_rules( $product_id ) {
		$product_id = absint( $product_id );
		if ( ! $product_id || ! taxonomy_exists( 'product_cat' ) ) {
			return array();
		}
		$ids = wp_get_post_terms(
			$product_id,
			'product_cat',
			array(
				'fields' => 'ids',
			)
		);
		if ( is_wp_error( $ids ) || ! is_array( $ids ) ) {
			return array();
		}
		return array_values( array_filter( array_map( 'absint', $ids ) ) );
	}

	/**
	 * Allowed background keys for settings.
	 *
	 * @return string[]
	 */
	private function get_allowed_background_keys() {
		if ( null !== $this->allowed_background_keys_cache ) {
			return $this->allowed_background_keys_cache;
		}
		$this->allowed_background_keys_cache = array(
			'studio_look',
			'everyday_look',
			'city_outing',
			'workday_style',
			'vacation_mood',
			'date_night',
			'party_moment',
			'wedding_guest',
			'active_day',
			'outdoor_escape',
			'cozy_home',
			'shopping_day',
		);
		return $this->allowed_background_keys_cache;
	}

	/**
	 * Background options for the generation settings UI and sanitizers.
	 *
	 * @return array<string, array{ label: string, preview: string }>
	 */
	private function get_background_options_data() {
		if ( null !== $this->background_options_data_cache ) {
			return $this->background_options_data_cache;
		}
		$data = array(
			'studio_look' => array(
				'label'   => __( 'Studio Look', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'everyday_look' => array(
				'label'   => __( 'Everyday Look', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'city_outing' => array(
				'label'   => __( 'City Outing', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'workday_style' => array(
				'label'   => __( 'Workday Style', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'vacation_mood' => array(
				'label'   => __( 'Vacation Mood', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'date_night' => array(
				'label'   => __( 'Date Night', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'party_moment' => array(
				'label'   => __( 'Party Moment', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'wedding_guest' => array(
				'label'   => __( 'Wedding Guest', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'active_day' => array(
				'label'   => __( 'Active Day', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'outdoor_escape' => array(
				'label'   => __( 'Outdoor Escape', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'cozy_home' => array(
				'label'   => __( 'Cozy Home', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
			'shopping_day' => array(
				'label'   => __( 'Shopping Day', 'etryon-virtual-try-on' ),
				'preview' => '',
			),
		);
		$bg_resp = get_transient( 'etryon_background_options_data' );
		if ( ! is_array( $bg_resp ) ) {
			$api     = new Etryon_Api();
			$bg_resp = $api->get_backgrounds();
			if ( ! empty( $bg_resp['items'] ) && is_array( $bg_resp['items'] ) ) {
				set_transient( 'etryon_background_options_data', $bg_resp, HOUR_IN_SECONDS );
			}
		}
		$items   = isset( $bg_resp['items'] ) && is_array( $bg_resp['items'] ) ? $bg_resp['items'] : array();
		if ( ! empty( $items ) ) {
			foreach ( $items as $it ) {
				$key = isset( $it['key'] ) ? $this->sanitize_background_key( (string) $it['key'] ) : null;
				if ( null === $key || ! isset( $data[ $key ] ) ) {
					continue;
				}
				$preview = isset( $it['preview_image_url'] ) ? (string) $it['preview_image_url'] : '';
				if ( '' !== $preview ) {
					$data[ $key ]['preview'] = $preview;
				}
				if ( ! empty( $it['name_en'] ) ) {
					$data[ $key ]['label'] = (string) $it['name_en'];
				}
			}
		}
		$this->background_options_data_cache = $data;
		return $this->background_options_data_cache;
	}

	private function get_text_option_keys() {
		return array(
			'etryon_text_btn_tryon',
			'etryon_text_tryon_btn_helper',
			'etryon_text_modal_title',
			'etryon_text_step1',
			'etryon_text_step2',
			'etryon_text_upload_photo_btn',
			'etryon_text_take_photo_btn',
			'etryon_text_recent_photo_btn',
			'etryon_text_change_photo',
			'etryon_text_generate_now_btn',
			'etryon_text_generating',
			'etryon_text_generating_hint',
			'etryon_text_result_title',
			'etryon_text_result_subtitle',
			'etryon_text_add_to_cart',
			'etryon_text_regenerate_btn',
			'etryon_text_download_btn',
			'etryon_text_cart_success_message',
			'etryon_text_continue_shopping_btn',
			'etryon_text_view_cart_btn',
			'etryon_text_history_title',
			'etryon_text_previous',
			'etryon_text_next',
			'etryon_text_bottom_terms',
			'etryon_text_ai_disclaimer',
		);
	}

	private function get_text_styles_style_option_keys() {
		return array(
			'etryon_style_surface_bg',
			'etryon_style_primary_color',
			'etryon_style_modal_radius',
			'etryon_style_text_color',
			'etryon_style_text_secondary',
			'etryon_style_font_title',
			'etryon_style_font_text',
			'etryon_style_primary_fg',
		);
	}

	private function get_text_styles_tab_keys() {
		return array(
			'button' => array(
				'labels' => array(
					'etryon_text_btn_tryon',
					'etryon_text_tryon_btn_helper',
				),
				'styles' => array(
					'etryon_style_tryon_btn_icon',
					'etryon_style_tryon_btn_position',
					'etryon_style_tryon_btn_mobile_width',
					'etryon_style_tryon_btn_bg',
					'etryon_style_tryon_btn_hover_bg',
					'etryon_style_tryon_btn_text',
					'etryon_style_tryon_btn_hover_text',
					'etryon_style_tryon_btn_radius',
				),
			),
			'general' => array(
				'labels' => array(
					'etryon_text_bottom_terms',
				),
				'styles' => $this->get_text_styles_style_option_keys(),
			),
			'home' => array(
				'labels' => array(
					'etryon_text_modal_title',
					'etryon_text_step1',
					'etryon_text_upload_photo_btn',
					'etryon_text_recent_photo_btn',
				),
				'styles' => array(),
			),
			'upload' => array(
				'labels' => array(
					'etryon_text_step2',
					'etryon_text_change_photo',
					'etryon_text_generate_now_btn',
				),
				'styles' => array(),
			),
			'generating' => array(
				'labels' => array(
					'etryon_text_generating',
					'etryon_text_generating_hint',
					'etryon_text_ai_disclaimer',
				),
				'styles' => array(),
			),
			'result' => array(
				'labels' => array(
					'etryon_text_result_title',
					'etryon_text_result_subtitle',
					'etryon_text_add_to_cart',
					'etryon_text_regenerate_btn',
					'etryon_text_download_btn',
					'etryon_text_cart_success_message',
					'etryon_text_continue_shopping_btn',
					'etryon_text_view_cart_btn',
				),
				'styles' => array(),
			),
			'history' => array(
				'labels' => array(
					'etryon_text_history_title',
					'etryon_text_previous',
					'etryon_text_next',
				),
				'styles' => array(),
			),
		);
	}

	private function register_text_keys_for_translation( $keys ) {
		foreach ( $keys as $k ) {
			$value = (string) get_option( $k, '' );
			if ( '' === $value ) {
				continue;
			}
			Etryon_I18n::register_admin_string( $k, $value );
		}
	}

	private function get_product_scope_value() {
		$scope = get_option( 'etryon_product_scope', 'all' );
		if ( in_array( $scope, array( 'all', 'category', 'product' ), true ) ) {
			return $scope;
		}
		if ( 'limited' === $scope ) {
			$enabled_category_ids = $this->sanitize_id_list( get_option( 'etryon_enabled_category_ids', array() ) );
			$enabled_product_ids  = $this->sanitize_id_list( get_option( 'etryon_enabled_product_ids', array() ) );
			if ( ! empty( $enabled_category_ids ) ) {
				return 'category';
			}
			if ( ! empty( $enabled_product_ids ) ) {
				return 'product';
			}
		}
		return 'all';
	}

	public function register_settings() {
		register_setting( 'etryon_generation_availability', 'etryon_product_scope', array( 'default' => 'all', 'sanitize_callback' => array( $this, 'sanitize_scope' ) ) );
		register_setting( 'etryon_generation_availability', 'etryon_enabled_category_ids', array( 'default' => array(), 'sanitize_callback' => array( $this, 'sanitize_id_list' ) ) );
		register_setting( 'etryon_generation_availability', 'etryon_enabled_product_ids', array( 'default' => array(), 'sanitize_callback' => array( $this, 'sanitize_id_list' ) ) );

		register_setting( 'etryon_generation_limits', 'etryon_daily_limit_enabled', array( 'default' => '0', 'sanitize_callback' => array( $this, 'sanitize_toggle' ) ) );
		register_setting( 'etryon_generation_limits', 'etryon_daily_limit_guest', array( 'default' => '', 'sanitize_callback' => array( $this, 'sanitize_daily_limit' ) ) );
		register_setting( 'etryon_generation_limits', 'etryon_daily_limit_user', array( 'default' => '', 'sanitize_callback' => array( $this, 'sanitize_daily_limit' ) ) );

		register_setting( 'etryon_generation_output', 'etryon_aspect_ratio', array( 'default' => '1:1', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_generation_output', 'etryon_vip_background_keys', array( 'default' => array( self::DEFAULT_BACKGROUND_KEY ), 'sanitize_callback' => array( $this, 'sanitize_background_vip_keys' ) ) );
		register_setting( 'etryon_generation_output', 'etryon_background_category_rules', array( 'default' => array(), 'sanitize_callback' => array( $this, 'sanitize_background_rule_map' ) ) );
		register_setting( 'etryon_generation_output', 'etryon_background_product_rules', array( 'default' => array(), 'sanitize_callback' => array( $this, 'sanitize_background_rule_map' ) ) );
		register_setting( 'etryon_generation_output', 'etryon_beauty_enabled', array( 'default' => '0', 'sanitize_callback' => array( $this, 'sanitize_beauty_enabled' ) ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_enabled', array( 'default' => '0', 'sanitize_callback' => array( $this, 'sanitize_post_offer_enabled' ) ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_code', array( 'default' => '', 'sanitize_callback' => array( $this, 'sanitize_post_offer_code' ) ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_title', array( 'default' => 'Like this look?', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_discount', array( 'default' => '10%', 'sanitize_callback' => array( $this, 'sanitize_post_offer_discount' ) ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_body', array( 'default' => 'Order now and use this code to save 10%.', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_cta', array( 'default' => 'Apply offer', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_post_tryon_offer', 'etryon_post_tryon_offer_delay_seconds', array( 'default' => '8', 'sanitize_callback' => array( $this, 'sanitize_post_offer_delay_seconds' ) ) );
		register_setting( 'etryon_ai_shopping_guide', 'etryon_style_verdict_enabled', array( 'default' => '0', 'sanitize_callback' => array( $this, 'sanitize_toggle' ) ) );
		register_setting( 'etryon_ai_shopping_guide', 'etryon_style_verdict_language', array( 'default' => 'auto', 'sanitize_callback' => array( $this, 'sanitize_style_verdict_language' ) ) );
		register_setting( 'etryon_ai_shopping_guide', 'etryon_style_verdict_tone', array( 'default' => 'friendly', 'sanitize_callback' => array( $this, 'sanitize_style_verdict_tone' ) ) );
		register_setting( 'etryon_ai_shopping_guide', 'etryon_style_verdict_show_chips', array( 'default' => '1', 'sanitize_callback' => array( $this, 'sanitize_toggle' ) ) );
		register_setting( 'etryon_ai_shopping_guide', 'etryon_style_verdict_show_tip', array( 'default' => '1', 'sanitize_callback' => array( $this, 'sanitize_toggle' ) ) );
		register_setting( 'etryon_storage', 'etryon_upload_allowed_types', array( 'default' => 'jpg,jpeg,png,webp', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_storage', 'etryon_upload_max_bytes', array( 'default' => 5242880, 'sanitize_callback' => 'absint' ) );
		register_setting( 'etryon_storage', 'etryon_recent_uploads_enabled', array( 'default' => '1', 'sanitize_callback' => array( $this, 'sanitize_toggle' ) ) );
		register_setting( 'etryon_storage', 'etryon_upload_retention_days', array( 'default' => '14', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_storage', 'etryon_generated_retention_days', array( 'default' => '7', 'sanitize_callback' => 'sanitize_text_field' ) );
		register_setting( 'etryon_options', 'etryon_poll_interval_ms', array( 'default' => 800, 'sanitize_callback' => 'absint' ) );
		register_setting( 'etryon_options', 'etryon_poll_max_count', array( 'default' => 180, 'sanitize_callback' => 'absint' ) );
	}

	public function sanitize_daily_limit( $value ) {
		$raw = is_string( $value ) ? trim( $value ) : (string) $value;
		if ( '' === $raw ) {
			return '';
		}
		if ( ! is_numeric( $raw ) ) {
			return '';
		}
		$n = (int) $raw;
		if ( $n < 0 ) {
			return '';
		}
		if ( 0 === $n ) {
			return '';
		}
		if ( $n > 10000 ) {
			$n = 10000;
		}
		return (string) $n;
	}

	public function sanitize_post_offer_delay_seconds( $value ) {
		$n = absint( $value );
		if ( $n < 1 ) {
			return '1';
		}
		if ( $n > 30 ) {
			return '30';
		}
		return (string) $n;
	}

	public function sanitize_post_offer_code( $value ) {
		$code = sanitize_text_field( (string) $value );
		return substr( trim( $code ), 0, 80 );
	}

	public function sanitize_post_offer_enabled( $value ) {
		$enabled = $this->sanitize_toggle( $value );
		if ( '1' !== $enabled ) {
			return '0';
		}

		$posted_code = '';
		if ( isset( $_POST['etryon_post_tryon_offer_code'] ) ) {
			$posted_code = $this->sanitize_post_offer_code( wp_unslash( $_POST['etryon_post_tryon_offer_code'] ) );
		}
		if ( '' === $posted_code ) {
			add_settings_error(
				'etryon_post_tryon_offer',
				'etryon_post_tryon_offer_code_required',
				__( 'Coupon code is required before enabling the post-try-on offer.', 'etryon-virtual-try-on' ),
				'error'
			);
			return '0';
		}

		return '1';
	}

	public function sanitize_post_offer_discount( $value ) {
		$text = sanitize_text_field( (string) $value );
		$text = preg_replace( '/\s+/', ' ', trim( $text ) );
		if ( '' === $text ) {
			return '10%';
		}
		return substr( $text, 0, 32 );
	}

	public function sanitize_style_verdict_language( $value ) {
		$value = sanitize_key( (string) $value );
		return in_array( $value, array( 'auto', 'en', 'zh' ), true ) ? $value : 'auto';
	}

	public function sanitize_style_verdict_tone( $value ) {
		$value = sanitize_key( (string) $value );
		return in_array( $value, array( 'friendly', 'concise', 'premium', 'playful' ), true ) ? $value : 'friendly';
	}

	private function get_post_offer_default_body( $discount ) {
		$discount = $this->sanitize_post_offer_discount( $discount );
		return sprintf(
			/* translators: %s is a merchant-configured discount value such as 10% or $5. */
			__( 'Order now and use this code to save %s.', 'etryon-virtual-try-on' ),
			$discount
		);
	}

	public function handle_save() {
		if ( ! isset( $_POST['etryon_text_styles_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['etryon_text_styles_nonce'] ) ), 'etryon_text_styles' ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$redirect = remove_query_arg( array( 'etryon_admin_saved', 'settings-updated' ) );

		$save_tab_raw = isset( $_POST['etryon_ts_save_tab'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['etryon_ts_save_tab'] ) ) : '';
		$intent_raw   = isset( $_POST['etryon_ts_intent'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['etryon_ts_intent'] ) ) : '';
		$save_tab     = in_array( $save_tab_raw, self::TS_TABS, true ) ? $save_tab_raw : '';
		$is_new_ui    = ( '' !== $save_tab );

		if ( $is_new_ui ) {
			$tabs = $this->get_text_styles_tab_keys();
			$meta = isset( $tabs[ $save_tab ] ) && is_array( $tabs[ $save_tab ] ) ? $tabs[ $save_tab ] : array( 'labels' => array(), 'styles' => array() );
			$label_keys = isset( $meta['labels'] ) && is_array( $meta['labels'] ) ? $meta['labels'] : array();
			$style_keys = isset( $meta['styles'] ) && is_array( $meta['styles'] ) ? $meta['styles'] : array();

			if ( 'restore_defaults' === $intent_raw ) {
				Etryon_Theme_Style_Capture::restore_tab( $save_tab, $label_keys, $style_keys );
				wp_safe_redirect( add_query_arg( array( 'etryon_admin_saved' => '1' ), $redirect ) );
				exit;
			}

			foreach ( $label_keys as $k ) {
				if ( ! isset( $_POST[ $k ] ) ) {
					continue;
				}
				$saved = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
				update_option( $k, $saved );
				Etryon_I18n::register_admin_string( $k, $saved );
			}

			foreach ( $style_keys as $k ) {
				if ( ! isset( $_POST[ $k ] ) ) {
					continue;
				}
				$raw = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
				if ( 'etryon_style_tryon_btn_position' === $k ) {
					update_option( $k, $this->sanitize_tryon_btn_position( $raw ) );
					continue;
				}
				if ( 'etryon_style_tryon_btn_mobile_width' === $k ) {
					update_option( $k, $this->sanitize_tryon_btn_mobile_width( $raw ) );
					continue;
				}
				update_option( $k, $raw );
			}

			if ( 'button' === $save_tab ) {
				$hide_btn_helper = isset( $_POST['etryon_hide_tryon_btn_helper'] ) && '1' === sanitize_text_field( wp_unslash( (string) $_POST['etryon_hide_tryon_btn_helper'] ) );
				update_option( 'etryon_hide_tryon_btn_helper', $hide_btn_helper ? 1 : 0 );
			}

			wp_safe_redirect( add_query_arg( array( 'etryon_admin_saved' => '1' ), $redirect ) );
			exit;
		}

		// Legacy save (kept for backward compatibility).
		$text_keys = $this->get_text_option_keys();
		$style_keys = array(
			'etryon_style_font_title',
			'etryon_style_font_text',
			'etryon_style_primary_color',
			'etryon_style_tryon_btn_position',
			'etryon_style_tryon_btn_mobile_width',
			'etryon_style_tryon_btn_bg',
			'etryon_style_tryon_btn_hover_bg',
			'etryon_style_tryon_btn_text',
			'etryon_style_tryon_btn_hover_text',
			'etryon_style_tryon_btn_radius',
		);

		if ( isset( $_POST['etryon_restore_text_labels'] ) ) {
			foreach ( $text_keys as $k ) {
				update_option( $k, '' );
			}
			wp_safe_redirect( add_query_arg( array( 'etryon_admin_saved' => '1' ), $redirect ) );
			exit;
		}

		if ( isset( $_POST['etryon_restore_style_tokens'] ) ) {
			foreach ( $style_keys as $k ) {
				update_option( $k, '' );
			}
			wp_safe_redirect( add_query_arg( array( 'etryon_admin_saved' => '1' ), $redirect ) );
			exit;
		}

		foreach ( $text_keys as $k ) {
			if ( isset( $_POST[ $k ] ) ) {
				$saved = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
				update_option( $k, $saved );
				Etryon_I18n::register_admin_string( $k, $saved );
			}
		}

		$hide_btn_helper = isset( $_POST['etryon_hide_tryon_btn_helper'] ) && '1' === sanitize_text_field( wp_unslash( (string) $_POST['etryon_hide_tryon_btn_helper'] ) );
		update_option( 'etryon_hide_tryon_btn_helper', $hide_btn_helper ? 1 : 0 );

		foreach ( $style_keys as $k ) {
			if ( ! isset( $_POST[ $k ] ) ) {
				continue;
			}
			if ( 'etryon_style_tryon_btn_position' === $k ) {
				update_option( $k, $this->sanitize_tryon_btn_position( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ) );
				continue;
			}
			if ( 'etryon_style_tryon_btn_mobile_width' === $k ) {
				update_option( $k, $this->sanitize_tryon_btn_mobile_width( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) ) );
				continue;
			}
			update_option( $k, sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) );
		}
		wp_safe_redirect( add_query_arg( array( 'etryon_admin_saved' => '1' ), $redirect ) );
		exit;
	}

	public function render_generation() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$aspect_ratio        = get_option( 'etryon_aspect_ratio', '1:1' );
		$beauty              = (int) get_option( 'etryon_beauty_enabled', 0 );
		$vip_background_keys = $this->get_background_keys_for_generation();
		$background_category_rules = $this->sanitize_background_rule_map( get_option( 'etryon_background_category_rules', array() ) );
		$background_product_rules  = $this->sanitize_background_rule_map( get_option( 'etryon_background_product_rules', array() ) );
		$product_scope = $this->get_product_scope_value();
		$enabled_category_ids = $this->sanitize_id_list( get_option( 'etryon_enabled_category_ids', array() ) );
		$enabled_product_ids  = $this->sanitize_id_list( get_option( 'etryon_enabled_product_ids', array() ) );
		$daily_limit_enabled  = (int) get_option( 'etryon_daily_limit_enabled', 0 );
		$daily_limit_guest    = (string) get_option( 'etryon_daily_limit_guest', '' );
		$daily_limit_user     = (string) get_option( 'etryon_daily_limit_user', '' );
		$aspect_options = array( 'auto' => 'Auto', '1:1' => '1:1', '3:4' => '3:4', '4:3' => '4:3', '9:16' => '9:16', '16:9' => '16:9' );
		$bg_options_data = $this->get_background_options_data();
		$scope_options = array(
			'all'      => __( 'Enable on all products', 'etryon-virtual-try-on' ),
			'category' => __( 'Enable by product category', 'etryon-virtual-try-on' ),
			'product'  => __( 'Enable by single product', 'etryon-virtual-try-on' ),
		);
		$product_categories = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => false,
				'orderby'    => 'name',
				'order'      => 'ASC',
			)
		);
		if ( is_wp_error( $product_categories ) ) {
			$product_categories = array();
		}
		$product_posts = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'orderby'        => 'title',
				'order'          => 'ASC',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		$products_for_settings = array();
		if ( ! empty( $product_posts ) ) {
			foreach ( $product_posts as $product_id ) {
				$title = get_the_title( $product_id );
				if ( '' === $title ) {
					continue;
				}
				$products_for_settings[] = array(
					'id'    => (int) $product_id,
					'title' => $title,
				);
			}
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin query args for success notice.
		$etryon_show_settings_saved_notice = isset( $_GET['settings-updated'] ) || isset( $_GET['etryon_admin_saved'] );
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/settings-generation.php';
	}

	public function render_marketing() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$post_offer_enabled = (int) get_option( 'etryon_post_tryon_offer_enabled', 0 );
		$post_offer_code    = (string) get_option( 'etryon_post_tryon_offer_code', '' );
		$post_offer_title   = (string) get_option( 'etryon_post_tryon_offer_title', 'Like this look?' );
		$post_offer_discount = (string) get_option( 'etryon_post_tryon_offer_discount', '10%' );
		$post_offer_body    = (string) get_option( 'etryon_post_tryon_offer_body', $this->get_post_offer_default_body( $post_offer_discount ) );
		if ( '' === trim( $post_offer_body ) || 'Complete your order now and save on this item.' === $post_offer_body ) {
			$post_offer_body = $this->get_post_offer_default_body( $post_offer_discount );
		}
		$post_offer_cta     = (string) get_option( 'etryon_post_tryon_offer_cta', 'Apply offer' );
		$post_offer_delay   = (string) get_option( 'etryon_post_tryon_offer_delay_seconds', '8' );
		$style_verdict_enabled = (int) get_option( 'etryon_style_verdict_enabled', 0 );
		$style_verdict_language = (string) get_option( 'etryon_style_verdict_language', 'auto' );
		$style_verdict_tone = (string) get_option( 'etryon_style_verdict_tone', 'friendly' );
		$style_verdict_show_chips = (int) get_option( 'etryon_style_verdict_show_chips', 1 );
		$style_verdict_show_tip = (int) get_option( 'etryon_style_verdict_show_tip', 1 );
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/settings-marketing.php';
	}

	public function render_text_styles() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$this->register_text_keys_for_translation( $this->get_text_option_keys() );
		$hide_tryon_btn_helper = (int) get_option( 'etryon_hide_tryon_btn_helper', 0 );

		$text_btn_tryon        = get_option( 'etryon_text_btn_tryon', '' );
		$text_tryon_btn_helper = get_option( 'etryon_text_tryon_btn_helper', '' );

		$text_modal_title        = get_option( 'etryon_text_modal_title', '' );
		$text_step1              = get_option( 'etryon_text_step1', '' );
		$text_step2              = get_option( 'etryon_text_step2', '' );
		$text_upload_photo_btn   = get_option( 'etryon_text_upload_photo_btn', '' );
		$text_take_photo_btn     = get_option( 'etryon_text_take_photo_btn', '' );
		$text_recent_photo_btn   = get_option( 'etryon_text_recent_photo_btn', '' );
		$text_change_photo       = get_option( 'etryon_text_change_photo', '' );
		$text_generate_now_btn   = get_option( 'etryon_text_generate_now_btn', '' );
		$text_generating         = get_option( 'etryon_text_generating', '' );
		$text_generating_hint    = get_option( 'etryon_text_generating_hint', '' );
		if ( preg_match( '/^Usually\\s+20\\s*(?:-|–|—)\\s*40\\s*(?:s|sec(?:onds)?)\\b/i', $text_generating_hint ) ) {
			$text_generating_hint = 'Usually 20–30s — your new look is on the way.';
		}
		$text_ai_disclaimer      = get_option( 'etryon_text_ai_disclaimer', '' );
		$text_result_title       = get_option( 'etryon_text_result_title', '' );
		$text_result_subtitle    = get_option( 'etryon_text_result_subtitle', '' );
		$text_add_to_cart        = get_option( 'etryon_text_add_to_cart', '' );
		$text_regenerate_btn     = get_option( 'etryon_text_regenerate_btn', '' );
		$text_download_btn       = get_option( 'etryon_text_download_btn', '' );
		$text_cart_success       = get_option( 'etryon_text_cart_success_message', '' );
		$text_continue_shopping  = get_option( 'etryon_text_continue_shopping_btn', '' );
		$text_view_cart          = get_option( 'etryon_text_view_cart_btn', '' );
		$text_history_title      = get_option( 'etryon_text_history_title', '' );
		$text_previous           = get_option( 'etryon_text_previous', '' );
		$text_next               = get_option( 'etryon_text_next', '' );
		$text_bottom_terms       = get_option( 'etryon_text_bottom_terms', '' );

		$style_surface_bg     = get_option( 'etryon_style_surface_bg', '' );
		$style_primary_color  = get_option( 'etryon_style_primary_color', '' );
		$style_modal_radius   = get_option( 'etryon_style_modal_radius', '' );
		$style_text_color     = get_option( 'etryon_style_text_color', '' );
		$style_text_secondary = get_option( 'etryon_style_text_secondary', '' );
		$style_font_title     = get_option( 'etryon_style_font_title', '' );
		$style_font_text      = get_option( 'etryon_style_font_text', '' );
		$style_primary_fg     = get_option( 'etryon_style_primary_fg', '' );

		$tryon_position_options = array(
			'below_title'       => __( 'Below product title', 'etryon-virtual-try-on' ),
			'below_price'       => __( 'Below price / rating', 'etryon-virtual-try-on' ),
			'below_excerpt'     => __( 'Below short description', 'etryon-virtual-try-on' ),
			'above_add_to_cart' => __( 'Above add to cart', 'etryon-virtual-try-on' ),
			'below_add_to_cart' => __( 'Below add to cart', 'etryon-virtual-try-on' ),
			'below_meta'        => __( 'Below product meta (SKU, categories, tags)', 'etryon-virtual-try-on' ),
			'bottom_summary'    => __( 'Bottom of product summary (after sharing)', 'etryon-virtual-try-on' ),
		);
		$raw_tryon_pos = get_option( 'etryon_style_tryon_btn_position', '' );
		$style_tryon_btn_position = isset( $tryon_position_options[ $raw_tryon_pos ] ) ? $raw_tryon_pos : 'above_add_to_cart';
		$tryon_btn_width_options = array(
			'auto' => __( 'Content width', 'etryon-virtual-try-on' ),
			'full' => __( 'Full width', 'etryon-virtual-try-on' ),
		);
		$raw_tryon_btn_w = get_option( 'etryon_style_tryon_btn_mobile_width', 'auto' );
		$style_tryon_btn_width = isset( $tryon_btn_width_options[ $raw_tryon_btn_w ] ) ? $raw_tryon_btn_w : 'auto';
		$style_tryon_btn_bg        = get_option( 'etryon_style_tryon_btn_bg', '' );
		$style_tryon_btn_hover_bg  = get_option( 'etryon_style_tryon_btn_hover_bg', '' );
		$style_tryon_btn_text      = get_option( 'etryon_style_tryon_btn_text', '' );
		$style_tryon_btn_hover_text = get_option( 'etryon_style_tryon_btn_hover_text', '' );
		$style_tryon_btn_radius    = get_option( 'etryon_style_tryon_btn_radius', '' );
		$style_tryon_btn_icon      = get_option( 'etryon_style_tryon_btn_icon', 'sparkle' );

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin query args for success notice.
		$etryon_show_settings_saved_notice = isset( $_GET['settings-updated'] ) || isset( $_GET['etryon_admin_saved'] );
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$etryon_theme_synced_notice        = isset( $_GET['etryon_theme_synced'] );
		$etryon_theme_sync_done            = (int) get_option( Etryon_Theme_Style_Capture::SYNC_DONE_OPTION, 0 );
		$etryon_theme_capture_url          = Etryon_Theme_Style_Capture::get_default_product_capture_url();
		$etryon_show_ts_onboarding         = ( ! $etryon_theme_sync_done ) && ( '' !== $etryon_theme_capture_url );
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/settings-text-styles.php';
	}

	public function render_storage() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$allowed_types   = get_option( 'etryon_upload_allowed_types', 'jpg,jpeg,png,webp' );
		$max_bytes       = (int) get_option( 'etryon_upload_max_bytes', 5242880 );
		$recent_enabled  = (int) get_option( 'etryon_recent_uploads_enabled', 1 );
		$upload_days     = get_option( 'etryon_upload_retention_days', '14' );
		$generated_days  = get_option( 'etryon_generated_retention_days', '7' );
		$php_upload_max  = wp_max_upload_size();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only admin query args for success notice.
		$etryon_show_settings_saved_notice = isset( $_GET['settings-updated'] ) || isset( $_GET['etryon_admin_saved'] );
		include ETRYON_TRYON_PLUGIN_DIR . 'admin/views/settings-storage.php';
	}
}

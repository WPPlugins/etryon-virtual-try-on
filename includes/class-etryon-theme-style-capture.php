<?php
/**
 * Storefront theme style capture for Text & Styles admin preview (default product page).
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_Theme_Style_Capture {

	public const SNAPSHOT_OPTION = 'etryon_theme_style_snapshot';
	public const SYNC_DONE_OPTION = 'etryon_text_styles_theme_sync_done';

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_rest' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'maybe_enqueue_capture' ), 25 );
	}

	/**
	 * Option keys written by capture / used for per-tab "Restore defaults" for theme-derived tokens.
	 *
	 * @return string[]
	 */
	public static function get_snapshot_keys() {
		return array(
			'etryon_style_tryon_btn_bg',
			'etryon_style_tryon_btn_hover_bg',
			'etryon_style_tryon_btn_text',
			'etryon_style_tryon_btn_hover_text',
			'etryon_style_tryon_btn_radius',
			'etryon_style_primary_color',
			'etryon_style_primary_fg',
			'etryon_style_font_title',
			'etryon_style_font_text',
		);
	}

	/**
	 * @return array<string, string>
	 */
	public static function get_snapshot_decoded() {
		$raw = (string) get_option( self::SNAPSHOT_OPTION, '' );
		$out = json_decode( $raw, true );
		return is_array( $out ) ? $out : array();
	}

	/**
	 * @param mixed $value Raw value.
	 * @return string
	 */
	public static function sanitize_snapshot_value( $value ) {
		$s = is_string( $value ) ? trim( $value ) : '';
		if ( strlen( $s ) > 2000 ) {
			$s = substr( $s, 0, 2000 );
		}
		return sanitize_text_field( $s );
	}

	/**
	 * First published product permalink with capture query args (nonce).
	 *
	 * @return string
	 */
	public static function get_default_product_capture_url() {
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'ID',
				'order'          => 'ASC',
				'fields'         => 'ids',
				'no_found_rows'  => true,
			)
		);
		if ( empty( $ids ) ) {
			return '';
		}
		$url = get_permalink( (int) $ids[0] );
		if ( ! $url ) {
			return '';
		}
		return add_query_arg(
			array(
				'etryon_capture_theme' => '1',
				'etryon_ts'            => wp_create_nonce( 'etryon_capture_theme' ),
			),
			$url
		);
	}

	public static function register_rest() {
		register_rest_route(
			'etryon/v1',
			'/theme-style-snapshot',
			array(
				'methods'             => 'POST',
				'callback'            => array( __CLASS__, 'rest_save' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);
	}

	/**
	 * @param WP_REST_Request $req Request.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function rest_save( $req ) {
		$params = $req->get_json_params();
		if ( ! is_array( $params ) ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'code'    => 'invalid_json',
				),
				400
			);
		}
		$allowed = self::get_snapshot_keys();
		$saved   = array();
		foreach ( $allowed as $key ) {
			if ( ! array_key_exists( $key, $params ) ) {
				continue;
			}
			$saved[ $key ] = self::sanitize_snapshot_value( $params[ $key ] );
		}
		if ( empty( $saved ) ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'code'    => 'empty_payload',
				),
				400
			);
		}
		$has_value = false;
		foreach ( $saved as $v ) {
			if ( '' !== trim( (string) $v ) ) {
				$has_value = true;
				break;
			}
		}
		if ( ! $has_value ) {
			return new WP_REST_Response(
				array(
					'success' => false,
					'code'    => 'no_computed_styles',
				),
				400
			);
		}
		foreach ( $saved as $key => $val ) {
			update_option( $key, $val );
		}
		update_option( self::SNAPSHOT_OPTION, wp_json_encode( $saved ), false );
		update_option( self::SYNC_DONE_OPTION, 1 );
		return new WP_REST_Response( array( 'success' => true ), 200 );
	}

	public static function maybe_enqueue_capture() {
		if ( ! function_exists( 'is_product' ) || ! is_product() ) {
			return;
		}
		if ( ! is_user_logged_in() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only gate for script enqueue; POST verified in REST.
		$capture_theme = isset( $_GET['etryon_capture_theme'] )
			? sanitize_text_field( wp_unslash( (string) $_GET['etryon_capture_theme'] ) )
			: '';
		if ( '1' !== $capture_theme ) {
			return;
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$nonce = isset( $_GET['etryon_ts'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['etryon_ts'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'etryon_capture_theme' ) ) {
			return;
		}
		$handle = 'etryon-theme-style-capture';
		$path   = ETRYON_TRYON_PLUGIN_DIR . 'public/js/theme-style-capture.js';
		$ver    = file_exists( $path ) ? (string) filemtime( $path ) : ETRYON_TRYON_VERSION;
		wp_enqueue_script(
			$handle,
			ETRYON_TRYON_PLUGIN_URL . 'public/js/theme-style-capture.js',
			array(),
			$ver,
			true
		);
		wp_localize_script(
			$handle,
			'etryonThemeCapture',
			array(
				'restUrl'    => rest_url( 'etryon/v1/theme-style-snapshot' ),
				'restNonce'  => wp_create_nonce( 'wp_rest' ),
				'returnUrl'  => add_query_arg(
					array(
						'page'                 => 'etryon-text-styles',
						'etryon_theme_synced'  => '1',
					),
					admin_url( 'admin.php' )
				),
			)
		);
	}

	/**
	 * Apply restore defaults for one Text & Styles tab (theme keys from snapshot; other keys per tab rules).
	 *
	 * @param string $save_tab Tab id.
	 * @param string[] $label_keys Label option keys.
	 * @param string[] $style_keys Style option keys for tab.
	 */
	public static function restore_tab( $save_tab, $label_keys, $style_keys ) {
		$snap       = self::get_snapshot_decoded();
		$theme_keys = self::get_snapshot_keys();
		foreach ( $label_keys as $k ) {
			update_option( $k, '' );
		}
		foreach ( $style_keys as $k ) {
			if ( in_array( $k, $theme_keys, true ) ) {
				$val = isset( $snap[ $k ] ) ? self::sanitize_snapshot_value( $snap[ $k ] ) : '';
				update_option( $k, $val );
				continue;
			}
			if ( 'button' === $save_tab ) {
				if ( 'etryon_style_tryon_btn_icon' === $k ) {
					update_option( $k, 'sparkle' );
				} elseif ( 'etryon_style_tryon_btn_position' === $k ) {
					update_option( $k, 'above_add_to_cart' );
				} elseif ( 'etryon_style_tryon_btn_mobile_width' === $k ) {
					update_option( $k, 'auto' );
				}
				continue;
			}
			if ( 'general' === $save_tab ) {
				update_option( $k, '' );
			}
		}
	}
}

<?php
/**
 * Lightweight translation bridge for option-based strings.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_I18n {

	private const GROUP = 'Etryon Try-On';

	public static function register_admin_string( $name, $value, $group = self::GROUP ) {
		$name  = (string) $name;
		$value = (string) $value;
		$group = (string) $group;

		if ( '' === $name || '' === $value ) {
			return;
		}

		if ( function_exists( 'pll_register_string' ) ) {
			pll_register_string( $name, $value, $group, false );
		}

		if ( has_action( 'wpml_register_single_string' ) || defined( 'ICL_SITEPRESS_VERSION' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML core hook.
			do_action( 'wpml_register_single_string', $group, $name, $value );
		}
	}

	public static function translate_admin_string( $name, $value, $group = self::GROUP ) {
		$name  = (string) $name;
		$value = (string) $value;
		$group = (string) $group;

		if ( '' === $value ) {
			return $value;
		}

		if ( function_exists( 'pll__' ) ) {
			$pll_value = pll__( $value );
			if ( is_string( $pll_value ) && '' !== $pll_value ) {
				return $pll_value;
			}
		}

		if ( has_filter( 'wpml_translate_single_string' ) || defined( 'ICL_SITEPRESS_VERSION' ) ) {
			// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WPML core filter.
			$translated = apply_filters( 'wpml_translate_single_string', $value, $group, $name );
			if ( is_string( $translated ) && '' !== $translated ) {
				return $translated;
			}
		}

		return $value;
	}

	public static function translate_option( $option_key, $default = '', $group = self::GROUP ) {
		$option_key = (string) $option_key;
		$default    = (string) $default;
		$group      = (string) $group;
		$raw        = get_option( $option_key, '' );
		$value      = '' !== $raw ? (string) $raw : $default;

		if ( '' === $value ) {
			return $value;
		}

		self::register_admin_string( $option_key, $value, $group );
		return self::translate_admin_string( $option_key, $value, $group );
	}
}

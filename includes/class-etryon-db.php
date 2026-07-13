<?php
/**
 * Database table creation and schema for etryon try-on plugin.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Etryon_DB {

	/**
	 * Create or update custom tables using dbDelta.
	 */
	public static function create_tables() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		$prefix          = $wpdb->prefix;

		$sql_generations = "CREATE TABLE {$prefix}etryon_generations (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			task_id VARCHAR(64) NOT NULL,
			client_request_id VARCHAR(64) DEFAULT NULL,
			session_id VARCHAR(64) NOT NULL,
			product_id BIGINT UNSIGNED NOT NULL,
			variation_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			status VARCHAR(20) NOT NULL DEFAULT 'pending',
			result_image_path VARCHAR(512) DEFAULT NULL,
			result_image_url VARCHAR(512) DEFAULT NULL,
			error_message TEXT DEFAULT NULL,
			created_at DATETIME NOT NULL,
			completed_at DATETIME DEFAULT NULL,
			generation_seconds INT UNSIGNED DEFAULT NULL,
			expires_at DATETIME DEFAULT NULL,
			user_acknowledged TINYINT(1) NOT NULL DEFAULT 0,
			PRIMARY KEY (id),
			UNIQUE KEY task_id (task_id),
			KEY session_id (session_id),
			KEY client_request_id (client_request_id),
			KEY status (status),
			KEY created_at (created_at),
			KEY expires_at (expires_at)
		) $charset_collate;";

		$sql_uploads = "CREATE TABLE {$prefix}etryon_uploaded_photos (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			session_id VARCHAR(64) NOT NULL,
			file_path VARCHAR(512) NOT NULL,
			file_url VARCHAR(512) NOT NULL,
			created_at DATETIME NOT NULL,
			expires_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			KEY session_id (session_id),
			KEY expires_at (expires_at)
		) $charset_collate;";

		$sql_daily_usage = "CREATE TABLE {$prefix}etryon_daily_usage (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			usage_date DATE NOT NULL,
			identity_type VARCHAR(16) NOT NULL,
			identity_value VARCHAR(128) NOT NULL,
			count INT UNSIGNED NOT NULL DEFAULT 0,
			updated_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY usage_identity (usage_date, identity_type, identity_value),
			KEY usage_date (usage_date)
		) $charset_collate;";

		$sql_analytics = "CREATE TABLE {$prefix}etryon_analytics_events (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			event_id VARCHAR(64) NOT NULL,
			event_name VARCHAR(32) NOT NULL,
			session_id VARCHAR(64) NOT NULL DEFAULT '',
			product_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			variation_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			task_id VARCHAR(64) DEFAULT NULL,
			amount DECIMAL(18,2) NOT NULL DEFAULT 0,
			currency VARCHAR(8) NOT NULL DEFAULT '',
			occurred_at DATETIME NOT NULL,
			PRIMARY KEY (id),
			UNIQUE KEY event_id (event_id),
			KEY event_name_time (event_name, occurred_at),
			KEY session_time (session_id, occurred_at)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql_generations );
		dbDelta( $sql_uploads );
		dbDelta( $sql_daily_usage );
		dbDelta( $sql_analytics );
	}

	/**
	 * Get table name for generations.
	 *
	 * @return string
	 */
	public static function table_generations() {
		global $wpdb;
		return $wpdb->prefix . 'etryon_generations';
	}

	/**
	 * Get table name for uploaded photos.
	 *
	 * @return string
	 */
	public static function table_uploaded_photos() {
		global $wpdb;
		return $wpdb->prefix . 'etryon_uploaded_photos';
	}

	/**
	 * Get table name for daily usage counters.
	 *
	 * @return string
	 */
	public static function table_daily_usage() {
		global $wpdb;
		return $wpdb->prefix . 'etryon_daily_usage';
	}

	/**
	 * Get table name for anonymous storefront analytics.
	 *
	 * @return string
	 */
	public static function table_analytics_events() {
		global $wpdb;
		return $wpdb->prefix . 'etryon_analytics_events';
	}
}

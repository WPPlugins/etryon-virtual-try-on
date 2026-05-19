<?php
/**
 * Fires when the plugin is uninstalled. Removes options and custom tables.
 *
 * @package etryon-virtual-try-on
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( defined( 'ETRYON_TRYON_PURGE_DATA_ON_UNINSTALL' ) && true !== ETRYON_TRYON_PURGE_DATA_ON_UNINSTALL ) {
	return;
}

if ( ! defined( 'ETRYON_TRYON_PURGE_DATA_ON_UNINSTALL' ) ) {
	return;
}

// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.NamingConventions.PrefixAllGlobals
global $wpdb;

$etryon_option_names = $wpdb->get_col(
	$wpdb->prepare(
		'SELECT option_name FROM %i WHERE option_name LIKE %s',
		$wpdb->options,
		$wpdb->esc_like( 'etryon_' ) . '%'
	)
);
foreach ( $etryon_option_names as $etryon_option_name ) {
	delete_option( $etryon_option_name );
}

$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'etryon_generations' ) );
$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'etryon_uploaded_photos' ) );
$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . 'etryon_daily_usage' ) );
// phpcs:enable WordPress.DB.DirectDatabaseQuery, WordPress.DB.DirectDatabaseQuery.SchemaChange, WordPress.NamingConventions.PrefixAllGlobals

delete_option( 'etryon_db_version' );

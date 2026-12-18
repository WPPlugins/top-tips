<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

function giltoptips_uninstall_site() {
	if ( '1' !== get_option( 'giltoptips_delete_data' ) ) {
		return;
	}

	global $wpdb;
	$tip_ids = $wpdb->get_col( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = %s", 'top-tips' ) );
	if ( $wpdb->last_error ) {
		error_log( 'Top Tips: Failed to retrieve tips during uninstall: ' . $wpdb->last_error );
		return;
	}

	foreach ( $tip_ids as $tip_id ) {
		if ( ! wp_delete_post( $tip_id, true ) ) {
			error_log( 'Top Tips: Failed to delete tip ' . (int) $tip_id . ' during uninstall.' );
			return;
		}
	}

	foreach ( array(
		'giltoptips_image',
		'giltoptips_bg_colour',
		'giltoptips_h_colour',
		'giltoptips_txt_colour',
		'giltoptips_a_colour',
		'giltoptips_ahov_colour',
		'giltoptips_delete_data',
		'gil_top_tips_settings',
	) as $option ) {
		delete_option( $option );
	}
}

if ( is_multisite() ) {
	global $wpdb;
	$site_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );
	if ( $wpdb->last_error ) {
		error_log( 'Top Tips: Failed to retrieve sites during uninstall: ' . $wpdb->last_error );
		return;
	}
	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );
		giltoptips_uninstall_site();
		restore_current_blog();
	}
} else {
	giltoptips_uninstall_site();
}

<?php
/**
 * Old main file upgrade routine (Thanks to RavanH for the idea)
 * 
 * This is the old plugin main file, it was the main plugin file until version 2.5.4
 * We'll keep this file for a couple more versions before removing it definitively.
 * 
 */

defined( 'WPINC' ) || die;

$wpcf7cf_old = 'contact-form-7-conditional-fields.php';
$wpcf7cf_new = 'conditional-fields.php';

// Change the active plugin settings to make WP start using the new one.
$wpcf7cf_active_plugins = (array) get_option( 'active_plugins', array() );

$wpcf7cf_old_plugin_array = array( basename( __DIR__ ) . '/' . $wpcf7cf_old );
$wpcf7cf_active_plugins   = array_diff( $wpcf7cf_active_plugins, $wpcf7cf_old_plugin_array );

$wpcf7cf_new_plugin = basename( __DIR__ ) . '/' . $wpcf7cf_new;
if ( ! in_array( $wpcf7cf_new_plugin, $wpcf7cf_active_plugins ) ) {
    $wpcf7cf_active_plugins[] = $wpcf7cf_new_plugin;

    include_once __DIR__ . '/' . $wpcf7cf_new;
}

// Update active plugins and never come back here.
update_option( 'active_plugins', $wpcf7cf_active_plugins );
<?php
/**
 * Uninstall handler for WeInc Website Builder.
 *
 * Removes the single option the plugin stores. The plugin creates no tables,
 * no files, and no other data.
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Option name is hardcoded because the plugin file is not loaded on uninstall.
delete_option( 'bwweinc_default_prompt' );

<?php
/**
 * Plugin Name:       Build with WeInc
 * Plugin URI:        https://we.inc
 * Description:       Add a "Build my website" button, as a shortcode or block, that sends visitors to the WeInc AI website builder.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.2
 * Author:            WeInc
 * Author URI:        https://we.inc
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       build-with-weinc
 *
 * Build with WeInc is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * Build with WeInc is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * @package BuildWithWeInc
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BWWEINC_VERSION', '1.0.0' );
define( 'BWWEINC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BWWEINC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BWWEINC_BUILD_URL', 'https://my.we.inc/build' );
define( 'BWWEINC_OPTION_DEFAULT_PROMPT', 'bwweinc_default_prompt' );

require BWWEINC_PLUGIN_DIR . 'includes/button.php';
require BWWEINC_PLUGIN_DIR . 'includes/shortcode.php';
require BWWEINC_PLUGIN_DIR . 'includes/block.php';
require BWWEINC_PLUGIN_DIR . 'includes/settings.php';

/**
 * Load the plugin text domain for translations.
 *
 * @return void
 */
function bwweinc_load_textdomain() {
	load_plugin_textdomain( 'build-with-weinc' );
}
add_action( 'init', 'bwweinc_load_textdomain' );

<?php
/**
 * Plugin Name:       WeInc Website Builder
 * Plugin URI:        https://github.com/umairalisadaqat/build-with-weinc
 * Description:       Add a "Build my website" button, as a shortcode or block, that sends visitors to the WeInc AI website builder.
 * Version:           1.0.3
 * Requires at least: 6.3
 * Requires PHP:      7.2
 * Author:            WeInc
 * Author URI:        https://we.inc
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       weinc-website-builder
 *
 * WeInc Website Builder is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * WeInc Website Builder is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BWWEINC_VERSION', '1.0.2' );
define( 'BWWEINC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BWWEINC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BWWEINC_BUILD_URL', 'https://my.we.inc/build' );
define( 'BWWEINC_OPTION_DEFAULT_PROMPT', 'bwweinc_default_prompt' );

require BWWEINC_PLUGIN_DIR . 'includes/button.php';
require BWWEINC_PLUGIN_DIR . 'includes/shortcode.php';
require BWWEINC_PLUGIN_DIR . 'includes/block.php';
require BWWEINC_PLUGIN_DIR . 'includes/settings.php';

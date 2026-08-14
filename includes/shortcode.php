<?php
/**
 * The [bwweinc_build_button] shortcode.
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode handler.
 *
 * Usage: [bwweinc_build_button text="Build my website" prompt="A cafe site"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string Button HTML.
 */
function bwweinc_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'text'   => '',
			'prompt' => '',
		),
		$atts,
		'bwweinc_build_button'
	);

	return bwweinc_render_button(
		sanitize_text_field( $atts['text'] ),
		sanitize_text_field( $atts['prompt'] )
	);
}
add_shortcode( 'bwweinc_build_button', 'bwweinc_shortcode' );

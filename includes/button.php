<?php
/**
 * Shared button renderer used by both the shortcode and the block.
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the button stylesheet so it can be enqueued on demand.
 *
 * @return void
 */
function bwweinc_register_style() {
	wp_register_style(
		'bwweinc-button',
		BWWEINC_PLUGIN_URL . 'assets/css/button.css',
		array(),
		BWWEINC_VERSION
	);
}
add_action( 'init', 'bwweinc_register_style' );

/**
 * Build the target URL for the WeInc builder.
 *
 * Always carries utm_source=wordpress_plugin. When a prompt is given (or a
 * default prompt is saved in Settings > WeInc) it is appended URL-encoded.
 *
 * @param string $prompt Optional prompt to prefill in the builder.
 * @return string Unescaped URL. Callers must escape with esc_url().
 */
function bwweinc_build_url( $prompt = '' ) {
	$url = BWWEINC_BUILD_URL . '?utm_source=wordpress_plugin';

	if ( '' === $prompt ) {
		$prompt = (string) get_option( BWWEINC_OPTION_DEFAULT_PROMPT, '' );
	}

	if ( '' !== $prompt ) {
		$url .= '&prompt=' . rawurlencode( $prompt );
	}

	return $url;
}

/**
 * Render the button markup. All dynamic output is escaped here.
 *
 * @param string $text   Button label. Falls back to a translated default.
 * @param string $prompt Optional prompt passed to the builder.
 * @return string Button HTML.
 */
function bwweinc_render_button( $text = '', $prompt = '' ) {
	wp_enqueue_style( 'bwweinc-button' );

	if ( '' === trim( (string) $text ) ) {
		$text = __( 'Build my website', 'weinc-website-builder' );
	}

	return sprintf(
		'<a class="bwweinc-button" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
		esc_url( bwweinc_build_url( (string) $prompt ) ),
		esc_html( $text )
	);
}

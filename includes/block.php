<?php
/**
 * The WeInc Website Builder editor block (dynamic, rendered server side).
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the editor script and the block itself from block.json.
 *
 * No build step: the editor script is plain JavaScript using the wp.* globals.
 *
 * @return void
 */
function bwweinc_register_block() {
	wp_register_script(
		'bwweinc-block-editor',
		BWWEINC_PLUGIN_URL . 'blocks/build-button/index.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		BWWEINC_VERSION,
		true
	);

	wp_set_script_translations( 'bwweinc-block-editor', 'weinc-website-builder' );

	register_block_type(
		BWWEINC_PLUGIN_DIR . 'blocks/build-button',
		array(
			'render_callback' => 'bwweinc_render_block',
		)
	);
}
add_action( 'init', 'bwweinc_register_block' );

/**
 * Server-side render callback for the block.
 *
 * @param array $attributes Block attributes from the editor.
 * @return string Button HTML.
 */
function bwweinc_render_block( $attributes ) {
	$text   = isset( $attributes['text'] ) ? sanitize_text_field( $attributes['text'] ) : '';
	$prompt = isset( $attributes['prompt'] ) ? sanitize_text_field( $attributes['prompt'] ) : '';

	return bwweinc_render_button( $text, $prompt );
}

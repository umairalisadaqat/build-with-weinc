<?php
/**
 * Settings > WeInc admin page. One option: the default prompt.
 *
 * Saving goes through options.php, so the nonce printed by settings_fields()
 * is verified by WordPress core before the sanitize callback runs.
 *
 * @package WeIncWebsiteBuilder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the setting, section, and field.
 *
 * @return void
 */
function bwweinc_register_settings() {
	register_setting(
		'bwweinc_settings',
		BWWEINC_OPTION_DEFAULT_PROMPT,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	add_settings_section(
		'bwweinc_section_main',
		__( 'Button defaults', 'weinc-website-builder' ),
		'__return_false',
		'weinc-website-builder'
	);

	add_settings_field(
		'bwweinc_default_prompt',
		__( 'Default prompt', 'weinc-website-builder' ),
		'bwweinc_field_default_prompt',
		'weinc-website-builder',
		'bwweinc_section_main',
		array( 'label_for' => 'bwweinc_default_prompt' )
	);
}
add_action( 'admin_init', 'bwweinc_register_settings' );

/**
 * Render the default prompt field.
 *
 * @return void
 */
function bwweinc_field_default_prompt() {
	$value = (string) get_option( BWWEINC_OPTION_DEFAULT_PROMPT, '' );
	?>
	<input
		type="text"
		id="bwweinc_default_prompt"
		name="<?php echo esc_attr( BWWEINC_OPTION_DEFAULT_PROMPT ); ?>"
		value="<?php echo esc_attr( $value ); ?>"
		class="regular-text"
		placeholder="<?php echo esc_attr__( 'A landing page for a family bakery', 'weinc-website-builder' ); ?>"
	/>
	<p class="description">
		<?php esc_html_e( 'Used when a button has no prompt of its own. The WeInc builder starts with this idea prefilled.', 'weinc-website-builder' ); ?>
	</p>
	<?php
}

/**
 * Add the page under Settings.
 *
 * @return void
 */
function bwweinc_add_settings_page() {
	add_options_page(
		__( 'WeInc', 'weinc-website-builder' ),
		__( 'WeInc', 'weinc-website-builder' ),
		'manage_options',
		'weinc-website-builder',
		'bwweinc_render_settings_page'
	);
}
add_action( 'admin_menu', 'bwweinc_add_settings_page' );

/**
 * Render the settings page.
 *
 * @return void
 */
function bwweinc_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p><?php esc_html_e( 'Defaults for the WeInc button. Add the button with the [bwweinc_build_button] shortcode or the WeInc Build Button block.', 'weinc-website-builder' ); ?></p>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'bwweinc_settings' );
			do_settings_sections( 'weinc-website-builder' );
			submit_button( __( 'Save settings', 'weinc-website-builder' ) );
			?>
		</form>
	</div>
	<?php
}

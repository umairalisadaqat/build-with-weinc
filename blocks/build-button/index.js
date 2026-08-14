/**
 * WeInc Website Builder block editor script.
 *
 * Plain JavaScript, no build step. Uses the wp.* globals provided by
 * WordPress (declared as script dependencies in PHP).
 *
 * The block is dynamic: save() returns null and the button markup is
 * rendered server side so the URL and escaping live in one place.
 *
 * @package WeIncWebsiteBuilder
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;

	registerBlockType( 'weinc-website-builder/build-button', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Button settings', 'weinc-website-builder' ) },
						el( TextControl, {
							label: __( 'Button text', 'weinc-website-builder' ),
							value: attributes.text,
							placeholder: __( 'Build my website', 'weinc-website-builder' ),
							onChange: function ( value ) {
								setAttributes( { text: value } );
							}
						} ),
						el( TextControl, {
							label: __( 'Prompt (optional)', 'weinc-website-builder' ),
							help: __( 'Prefills the WeInc builder with this idea. Leave empty to use the default prompt from Settings > WeInc.', 'weinc-website-builder' ),
							value: attributes.prompt,
							onChange: function ( value ) {
								setAttributes( { prompt: value } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'span',
						{ className: 'bwweinc-button' },
						attributes.text || __( 'Build my website', 'weinc-website-builder' )
					)
				)
			);
		},

		save: function () {
			return null;
		}
	} );
} )( window.wp );

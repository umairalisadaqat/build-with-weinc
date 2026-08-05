/**
 * WeInc Build Button block editor script.
 *
 * Plain JavaScript, no build step. Uses the wp.* globals provided by
 * WordPress (declared as script dependencies in PHP).
 *
 * The block is dynamic: save() returns null and the button markup is
 * rendered server side so the URL and escaping live in one place.
 *
 * @package BuildWithWeInc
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

	registerBlockType( 'build-with-weinc/build-button', {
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
						{ title: __( 'Button settings', 'build-with-weinc' ) },
						el( TextControl, {
							label: __( 'Button text', 'build-with-weinc' ),
							value: attributes.text,
							placeholder: __( 'Build my website', 'build-with-weinc' ),
							onChange: function ( value ) {
								setAttributes( { text: value } );
							}
						} ),
						el( TextControl, {
							label: __( 'Prompt (optional)', 'build-with-weinc' ),
							help: __( 'Prefills the WeInc builder with this idea. Leave empty to use the default prompt from Settings > WeInc.', 'build-with-weinc' ),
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
						attributes.text || __( 'Build my website', 'build-with-weinc' )
					)
				)
			);
		},

		save: function () {
			return null;
		}
	} );
} )( window.wp );

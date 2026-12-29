( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var ToggleControl = wp.components.ToggleControl;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ServerSideRender = wp.serverSideRender;

	registerBlockType( 'polietisur/quote-form', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Configuración del formulario', initialOpen: true },
						el( ToggleControl, {
							label: 'Mostrar panel lateral de datos comerciales',
							checked: attributes.showContactPanel,
							onChange: function ( value ) {
								setAttributes( { showContactPanel: value } );
							},
						} ),
						attributes.showContactPanel &&
							el( TextControl, {
								label: 'Título del panel',
								value: attributes.panelTitle,
								onChange: function ( value ) {
									setAttributes( { panelTitle: value } );
								},
							} ),
						attributes.showContactPanel &&
							el( TextareaControl, {
								label: 'Texto introductorio',
								value: attributes.panelIntro,
								onChange: function ( value ) {
									setAttributes( { panelIntro: value } );
								},
							} ),
						el( TextControl, {
							label: 'Texto del botón enviar',
							value: attributes.submitLabel,
							onChange: function ( value ) {
								setAttributes( { submitLabel: value } );
							},
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/quote-form',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );

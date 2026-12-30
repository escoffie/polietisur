( function ( wp ) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var SelectControl = wp.components.SelectControl;
	var ServerSideRender = wp.serverSideRender;

	function textField( label, key, attributes, setAttributes, multiline ) {
		var Control = multiline ? TextareaControl : TextControl;
		return el( Control, {
			label: label,
			value: attributes[ key ] || '',
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			},
		} );
	}

	registerBlockType( 'polietisur/cta-band', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Textos', initialOpen: true },
						textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
						textField( 'Título', 'title', attributes, setAttributes ),
						textField( 'Descripción', 'text', attributes, setAttributes, true ),
						textField( 'Nota al pie (opcional)', 'footnote', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Botón primario', initialOpen: false },
						textField( 'Texto', 'primaryLabel', attributes, setAttributes ),
						textField( 'URL destino', 'primaryUrl', attributes, setAttributes ),
						el( SelectControl, {
							label: 'Estilo',
							value: attributes.primaryStyle,
							options: [
								{ label: 'Verde Polietisur', value: 'pol-primary' },
								{ label: 'Amarillo Súper Rollito', value: 'pol-rollito' },
							],
							onChange: function ( value ) {
								setAttributes( { primaryStyle: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: 'Botón secundario', initialOpen: false },
						el( SelectControl, {
							label: 'Tipo',
							value: attributes.secondaryMode,
							options: [
								{ label: 'WhatsApp sincronizado (Ajustes → Polietisur)', value: 'whatsapp' },
								{ label: 'Enlace interno o externo', value: 'link' },
								{ label: 'Ocultar botón secundario', value: 'none' },
							],
							onChange: function ( value ) {
								setAttributes( { secondaryMode: value } );
							},
						} ),
						attributes.secondaryMode !== 'none' &&
							el(
								Fragment,
								null,
								textField( 'Texto', 'secondaryLabel', attributes, setAttributes ),
								attributes.secondaryMode === 'whatsapp' &&
									textField( 'Mensaje inicial de WhatsApp (opcional)', 'whatsappMessage', attributes, setAttributes, true ),
								attributes.secondaryMode === 'link' &&
									textField( 'URL destino', 'secondaryUrl', attributes, setAttributes ),
								el( SelectControl, {
									label: 'Estilo',
									value: attributes.secondaryStyle,
									options: [
										{ label: 'WhatsApp verde', value: 'pol-whatsapp' },
										{ label: 'Contorno claro', value: 'pol-outline-light' },
									],
									onChange: function ( value ) {
										setAttributes( { secondaryStyle: value } );
									},
								} )
							)
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/cta-band',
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

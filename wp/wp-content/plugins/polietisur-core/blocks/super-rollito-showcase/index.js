( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var ServerSideRender = wp.serverSideRender;

	function textField( label, key, attributes, setAttributes, multiline ) {
		var Control = multiline ? TextareaControl : TextControl;
		return el( Control, {
			label: label,
			value: attributes[ key ],
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			},
		} );
	}

	registerBlockType( 'polietisur/super-rollito-showcase', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );

			return el(
				wp.element.Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Hero Súper Rollito', initialOpen: true },
						textField( 'Etiqueta superior', 'heroEyebrow', attributes, setAttributes ),
						textField( 'Título principal', 'heroTitle', attributes, setAttributes ),
						textField( 'Texto principal', 'heroLead', attributes, setAttributes, true ),
						textField( 'Etiqueta del selector', 'switcherLabel', attributes, setAttributes ),
						textField( 'Botón primario', 'heroPrimaryCta', attributes, setAttributes ),
						textField( 'Botón secundario', 'heroSecondaryCta', attributes, setAttributes )
					),
					el(
						PanelBody,
						{ title: 'Comparativa de versiones', initialOpen: false },
						textField( 'Etiqueta superior', 'variantsEyebrow', attributes, setAttributes ),
						textField( 'Título', 'variantsTitle', attributes, setAttributes ),
						textField( 'Descripción', 'variantsLead', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Súper Rollito Negro', initialOpen: false },
						textField( 'Etiqueta', 'negroEyebrow', attributes, setAttributes ),
						textField( 'Título', 'negroTitle', attributes, setAttributes ),
						textField( 'Descripción', 'negroDescription', attributes, setAttributes, true ),
						textField( 'Material', 'negroMaterial', attributes, setAttributes )
					),
					el(
						PanelBody,
						{ title: 'Súper Rollito Dorado', initialOpen: false },
						textField( 'Etiqueta', 'doradoEyebrow', attributes, setAttributes ),
						textField( 'Título', 'doradoTitle', attributes, setAttributes ),
						textField( 'Descripción', 'doradoDescription', attributes, setAttributes, true ),
						textField( 'Material', 'doradoMaterial', attributes, setAttributes )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/super-rollito-showcase',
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

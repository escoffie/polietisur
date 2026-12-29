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

	registerBlockType( 'polietisur/product-catalog', {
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
						{ title: 'Opciones del catálogo', initialOpen: true },
						el( ToggleControl, {
							label: 'Mostrar filtros por línea',
							checked: attributes.showFilter,
							onChange: function ( value ) {
								setAttributes( { showFilter: value } );
							},
						} ),
						attributes.showFilter &&
							el( TextControl, {
								label: 'Etiqueta del botón "Todos"',
								value: attributes.filterAllLabel,
								onChange: function ( value ) {
									setAttributes( { filterAllLabel: value } );
								},
							} ),
						el( ToggleControl, {
							label: 'Mostrar nota técnica al pie',
							checked: attributes.showTechnicalNote,
							onChange: function ( value ) {
								setAttributes( { showTechnicalNote: value } );
							},
						} ),
						attributes.showTechnicalNote &&
							el( TextareaControl, {
								label: 'Texto de nota técnica',
								value: attributes.technicalNote,
								onChange: function ( value ) {
									setAttributes( { technicalNote: value } );
								},
							} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/product-catalog',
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

( function ( wp ) {
	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var Button = wp.components.Button;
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

	registerBlockType( 'polietisur/super-rollito-spotlight', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var highlights = Array.isArray( attributes.highlights ) ? attributes.highlights : [];

			function updateHighlight( index, field, value ) {
				var next = highlights.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					var copy = Object.assign( {}, item );
					copy[ field ] = value;
					return copy;
				} );
				setAttributes( { highlights: next } );
			}

			function addHighlight() {
				setAttributes( {
					highlights: highlights.concat( [ { title: 'Nuevo punto', text: 'Descripción breve.' } ] ),
				} );
			}

			function removeHighlight( index ) {
				setAttributes( {
					highlights: highlights.filter( function ( _, i ) {
						return i !== index;
					} ),
				} );
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Contenido principal', initialOpen: true },
						textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
						textField( 'Título', 'title', attributes, setAttributes ),
						textField( 'Descripción', 'description', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Puntos destacados', initialOpen: false },
						highlights.map( function ( item, idx ) {
							return el(
								'div',
								{
									key: idx,
									style: {
										marginBottom: '12px',
										paddingBottom: '12px',
										borderBottom: '1px solid #e2e8f0',
									},
								},
								el( TextControl, {
									label: 'Punto ' + ( idx + 1 ) + ' — Título',
									value: item.title || '',
									onChange: function ( value ) {
										updateHighlight( idx, 'title', value );
									},
								} ),
								el( TextareaControl, {
									label: 'Punto ' + ( idx + 1 ) + ' — Texto',
									value: item.text || '',
									onChange: function ( value ) {
										updateHighlight( idx, 'text', value );
									},
								} ),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'link',
										onClick: function () {
											removeHighlight( idx );
										},
									},
									'Quitar punto'
								)
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addHighlight }, 'Agregar punto' )
					),
					el(
						PanelBody,
						{ title: 'Botones de acción', initialOpen: false },
						textField( 'Texto botón primario', 'primaryLabel', attributes, setAttributes ),
						textField( 'URL botón primario', 'primaryUrl', attributes, setAttributes ),
						textField( 'Texto botón secundario', 'secondaryLabel', attributes, setAttributes ),
						textField( 'URL botón secundario', 'secondaryUrl', attributes, setAttributes )
					),
					el(
						PanelBody,
						{ title: 'Fotografía y etiquetas', initialOpen: false },
						el(
							MediaUploadCheck,
							null,
							el( MediaUpload, {
								onSelect: function ( media ) {
									setAttributes( {
										stageImageId: media.id || 0,
										stageImageUrl: media.url || '',
										stageImageAlt: media.alt || attributes.stageImageAlt,
									} );
								},
								allowedTypes: [ 'image' ],
								value: attributes.stageImageId,
								render: function ( obj ) {
									return el(
										'div',
										{ style: { display: 'flex', gap: '8px', marginBottom: '12px', flexWrap: 'wrap' } },
										el(
											Button,
											{ variant: 'secondary', onClick: obj.open },
											attributes.stageImageId ? 'Cambiar fotografía' : 'Elegir de biblioteca'
										),
										attributes.stageImageId > 0 &&
											el(
												Button,
												{
													variant: 'link',
													isDestructive: true,
													onClick: function () {
														setAttributes( { stageImageId: 0, stageImageUrl: '' } );
													},
												},
												'Usar foto por defecto'
											)
									);
								},
							} )
						),
						textField( 'Texto alternativo (alt)', 'stageImageAlt', attributes, setAttributes ),
						textField( 'Etiqueta 1', 'pillPrimary', attributes, setAttributes ),
						textField( 'Etiqueta 2', 'pillSecondary', attributes, setAttributes )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/super-rollito-spotlight',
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

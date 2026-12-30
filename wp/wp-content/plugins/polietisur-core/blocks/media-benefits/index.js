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
	var SelectControl = wp.components.SelectControl;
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

	registerBlockType( 'polietisur/media-benefits', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var items = Array.isArray( attributes.items ) ? attributes.items : [];

			function updateItem( index, field, value ) {
				var next = items.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					var copy = Object.assign( {}, item );
					copy[ field ] = value;
					return copy;
				} );
				setAttributes( { items: next } );
			}

			function addItem() {
				setAttributes( {
					items: items.concat( [ { title: 'Nuevo beneficio', text: 'Descripción breve.' } ] ),
				} );
			}

			function removeItem( index ) {
				setAttributes( {
					items: items.filter( function ( _, i ) {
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
						{ title: 'Diseño', initialOpen: true },
						el( SelectControl, {
							label: 'Fondo de sección',
							value: attributes.surface || 'surface',
							options: [
								{ label: 'Superficie suave (surface)', value: 'surface' },
								{ label: 'Superficie alternativa (surface-alt)', value: 'surface-alt' },
								{ label: 'Sin fondo (blanco)', value: 'none' },
							],
							onChange: function ( value ) {
								setAttributes( { surface: value } );
							},
						} ),
						el( SelectControl, {
							label: 'Posición de la fotografía',
							value: attributes.mediaPosition || 'left',
							options: [
								{ label: 'Izquierda', value: 'left' },
								{ label: 'Derecha', value: 'right' },
							],
							onChange: function ( value ) {
								setAttributes( { mediaPosition: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: 'Encabezado', initialOpen: false },
						textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
						textField( 'Título', 'title', attributes, setAttributes ),
						textField( 'Descripción', 'lead', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Fotografía', initialOpen: false },
						el(
							MediaUploadCheck,
							null,
							el( MediaUpload, {
								onSelect: function ( media ) {
									setAttributes( {
										imageId: media.id || 0,
										imageUrl: media.url || '',
										imageAlt: media.alt || attributes.imageAlt,
									} );
								},
								allowedTypes: [ 'image' ],
								value: attributes.imageId,
								render: function ( obj ) {
									return el(
										'div',
										{ style: { display: 'flex', gap: '8px', marginBottom: '12px', flexWrap: 'wrap' } },
										el(
											Button,
											{ variant: 'secondary', onClick: obj.open },
											attributes.imageId ? 'Cambiar fotografía' : 'Elegir de biblioteca'
										),
										attributes.imageId > 0 &&
											el(
												Button,
												{
													variant: 'link',
													isDestructive: true,
													onClick: function () {
														setAttributes( { imageId: 0, imageUrl: '' } );
													},
												},
												'Usar foto por defecto'
											)
									);
								},
							} )
						),
						textField( 'Texto alternativo (alt)', 'imageAlt', attributes, setAttributes ),
						textField( 'Pie de foto', 'imageCaption', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Beneficios (' + items.length + ')', initialOpen: false },
						items.map( function ( item, idx ) {
							return el(
								'div',
								{
									key: idx,
									style: {
										marginBottom: '14px',
										paddingBottom: '12px',
										borderBottom: '1px solid #e2e8f0',
									},
								},
								el( TextControl, {
									label: 'Beneficio ' + ( idx + 1 ) + ' — Título',
									value: item.title || '',
									onChange: function ( value ) {
										updateItem( idx, 'title', value );
									},
								} ),
								el( TextareaControl, {
									label: 'Beneficio ' + ( idx + 1 ) + ' — Texto',
									value: item.text || '',
									onChange: function ( value ) {
										updateItem( idx, 'text', value );
									},
								} ),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'link',
										onClick: function () {
											removeItem( idx );
										},
									},
									'Quitar beneficio'
								)
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addItem }, 'Agregar beneficio' )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/media-benefits',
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

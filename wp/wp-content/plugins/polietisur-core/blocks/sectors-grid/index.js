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
	var ToggleControl = wp.components.ToggleControl;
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

	registerBlockType( 'polietisur/sectors-grid', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var items = Array.isArray( attributes.items ) ? attributes.items : [];

			function updateItem( index, patch ) {
				var next = items.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					return Object.assign( {}, item, patch );
				} );
				setAttributes( { items: next } );
			}

			function addItem() {
				setAttributes( {
					items: items.concat( [
						{
							eyebrow: 'Sector B2B',
							eyebrowTone: 'green',
							title: 'Nuevo sector',
							text: 'Descripción breve de aplicaciones y suministros.',
							imageId: 0,
							imageUrl: '',
							defaultImage: '',
						},
					] ),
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
							value: attributes.surface || 'surface-alt',
							options: [
								{ label: 'Superficie alternativa (surface-alt)', value: 'surface-alt' },
								{ label: 'Superficie suave (surface)', value: 'surface' },
								{ label: 'Sin fondo (blanco)', value: 'none' },
							],
							onChange: function ( value ) {
								setAttributes( { surface: value } );
							},
						} ),
						el( ToggleControl, {
							label: 'Mostrar encabezado de sección',
							checked: !! attributes.showHeader,
							onChange: function ( value ) {
								setAttributes( { showHeader: value } );
							},
						} )
					),
					!! attributes.showHeader &&
						el(
							PanelBody,
							{ title: 'Encabezado de sección', initialOpen: false },
							textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
							textField( 'Título', 'title', attributes, setAttributes ),
							textField( 'Descripción', 'lead', attributes, setAttributes, true )
						),
					el(
						PanelBody,
						{ title: 'Sectores (' + items.length + ')', initialOpen: false },
						items.map( function ( item, idx ) {
							var hasCustomImage = item.imageId > 0 || !! item.imageUrl;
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
									label: 'Sector ' + ( idx + 1 ) + ' — Etiqueta',
									value: item.eyebrow || '',
									onChange: function ( value ) {
										updateItem( idx, { eyebrow: value } );
									},
								} ),
								el( SelectControl, {
									label: 'Color de etiqueta',
									value: item.eyebrowTone || 'green',
									options: [
										{ label: 'Verde Polietisur', value: 'green' },
										{ label: 'Azul industrial', value: 'blue' },
									],
									onChange: function ( value ) {
										updateItem( idx, { eyebrowTone: value } );
									},
								} ),
								el( TextControl, {
									label: 'Sector ' + ( idx + 1 ) + ' — Título',
									value: item.title || '',
									onChange: function ( value ) {
										updateItem( idx, { title: value } );
									},
								} ),
								el( TextareaControl, {
									label: 'Sector ' + ( idx + 1 ) + ' — Descripción',
									value: item.text || '',
									onChange: function ( value ) {
										updateItem( idx, { text: value } );
									},
								} ),
								el(
									MediaUploadCheck,
									null,
									el( MediaUpload, {
										onSelect: function ( media ) {
											updateItem( idx, {
												imageId: media.id || 0,
												imageUrl: media.url || '',
											} );
										},
										allowedTypes: [ 'image' ],
										value: item.imageId || 0,
										render: function ( obj ) {
											return el(
												'div',
												{ style: { display: 'flex', gap: '8px', marginBottom: '8px', flexWrap: 'wrap' } },
												el(
													Button,
													{ variant: 'secondary', onClick: obj.open },
													hasCustomImage ? 'Cambiar fotografía' : 'Elegir fotografía'
												),
												item.imageId > 0 &&
													el(
														Button,
														{
															variant: 'link',
															isDestructive: true,
															onClick: function () {
																updateItem( idx, { imageId: 0, imageUrl: '' } );
															},
														},
														'Usar foto por defecto'
													)
											);
										},
									} )
								),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'link',
										onClick: function () {
											removeItem( idx );
										},
									},
									'Quitar sector'
								)
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addItem }, 'Agregar sector' )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/sectors-grid',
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

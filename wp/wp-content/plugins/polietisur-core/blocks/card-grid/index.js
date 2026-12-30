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

	function padStep( num ) {
		return num < 10 ? '0' + num : String( num );
	}

	registerBlockType( 'polietisur/card-grid', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var variant = attributes.variant || 'overview';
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
				var nextNum = padStep( items.length + 1 );
				var entry =
					variant === 'overview'
						? {
								badge: 'Etiqueta',
								badgeTone: 'green',
								title: 'Nueva tarjeta',
								text: 'Descripción breve.',
								linkLabel: 'Ver más →',
								linkUrl: '/productos/',
						  }
						: {
								badge: nextNum,
								badgeTone: 'green',
								title: 'Nuevo elemento',
								text: 'Descripción breve.',
								linkLabel: '',
								linkUrl: '',
						  };
				setAttributes( { items: items.concat( [ entry ] ) } );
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
						{ title: 'Diseño y variante', initialOpen: true },
						el( SelectControl, {
							label: 'Variante visual',
							value: variant,
							options: [
								{ label: 'Resumen editorial (2 columnas con enlace)', value: 'overview' },
								{ label: 'Ciclo circular (4 columnas numeradas)', value: 'cycle' },
								{ label: 'Valores institucionales (intro fija + lista)', value: 'values' },
							],
							onChange: function ( value ) {
								setAttributes( { variant: value } );
							},
						} ),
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
						el( ToggleControl, {
							label: 'Sin espacio superior (pegar a sección previa)',
							checked: !! attributes.compactTop,
							onChange: function ( value ) {
								setAttributes( { compactTop: value } );
							},
						} ),
						el( ToggleControl, {
							label: 'Mostrar encabezado de sección',
							checked: attributes.showHeader !== false,
							onChange: function ( value ) {
								setAttributes( { showHeader: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: 'Encabezado de sección', initialOpen: false },
						textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
						textField( 'Título', 'title', attributes, setAttributes ),
						textField( 'Descripción', 'lead', attributes, setAttributes, true ),
						variant === 'values' &&
							el(
								Fragment,
								null,
								textField( 'Texto botón (opcional)', 'ctaLabel', attributes, setAttributes ),
								textField( 'URL botón', 'ctaUrl', attributes, setAttributes )
							)
					),
					el(
						PanelBody,
						{ title: 'Tarjetas (' + items.length + ')', initialOpen: false },
						items.map( function ( item, idx ) {
							var badgeLabel =
								variant === 'overview'
									? 'Tarjeta ' + ( idx + 1 ) + ' — Etiqueta'
									: 'Tarjeta ' + ( idx + 1 ) + ' — Número / paso';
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
									label: badgeLabel,
									value: item.badge || '',
									onChange: function ( value ) {
										updateItem( idx, 'badge', value );
									},
								} ),
								variant === 'overview' &&
									el( SelectControl, {
										label: 'Color de etiqueta',
										value: item.badgeTone || 'green',
										options: [
											{ label: 'Verde Polietisur', value: 'green' },
											{ label: 'Azul industrial', value: 'blue' },
										],
										onChange: function ( value ) {
											updateItem( idx, 'badgeTone', value );
										},
									} ),
								el( TextControl, {
									label: 'Tarjeta ' + ( idx + 1 ) + ' — Título',
									value: item.title || '',
									onChange: function ( value ) {
										updateItem( idx, 'title', value );
									},
								} ),
								el( TextareaControl, {
									label: 'Tarjeta ' + ( idx + 1 ) + ' — Texto',
									value: item.text || '',
									onChange: function ( value ) {
										updateItem( idx, 'text', value );
									},
								} ),
								variant === 'overview' &&
									el(
										Fragment,
										null,
										el( TextControl, {
											label: 'Tarjeta ' + ( idx + 1 ) + ' — Texto del enlace',
											value: item.linkLabel || '',
											onChange: function ( value ) {
												updateItem( idx, 'linkLabel', value );
											},
										} ),
										el( TextControl, {
											label: 'Tarjeta ' + ( idx + 1 ) + ' — URL del enlace',
											value: item.linkUrl || '',
											onChange: function ( value ) {
												updateItem( idx, 'linkUrl', value );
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
									'Quitar tarjeta'
								)
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addItem }, 'Agregar tarjeta' )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/card-grid',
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

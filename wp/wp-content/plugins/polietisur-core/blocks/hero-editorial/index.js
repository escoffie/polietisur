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

	registerBlockType( 'polietisur/hero-editorial', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var facts = Array.isArray( attributes.facts ) ? attributes.facts : [];

			function updateFact( index, field, value ) {
				var next = facts.map( function ( item, i ) {
					if ( i !== index ) {
						return item;
					}
					var copy = Object.assign( {}, item );
					copy[ field ] = value;
					return copy;
				} );
				setAttributes( { facts: next } );
			}

			function addFact() {
				setAttributes( {
					facts: facts.concat( [ { title: 'Nuevo pilar', text: 'Descripción breve.' } ] ),
				} );
			}

			function removeFact( index ) {
				setAttributes( {
					facts: facts.filter( function ( _, i ) {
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
						textField( 'Título principal', 'titleMain', attributes, setAttributes ),
						textField( 'Título resaltado (verde)', 'titleAccent', attributes, setAttributes ),
						textField( 'Texto descriptivo', 'lead', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Botones de acción', initialOpen: false },
						textField( 'Texto botón primario', 'primaryCtaLabel', attributes, setAttributes ),
						textField( 'URL botón primario', 'primaryCtaUrl', attributes, setAttributes ),
						textField( 'Texto botón secundario', 'secondaryCtaLabel', attributes, setAttributes ),
						textField( 'URL botón secundario', 'secondaryCtaUrl', attributes, setAttributes )
					),
					el(
						PanelBody,
						{ title: 'Pilares de operación', initialOpen: false },
						facts.map( function ( fact, idx ) {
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
									label: 'Pilar ' + ( idx + 1 ) + ' — Título',
									value: fact.title || '',
									onChange: function ( value ) {
										updateFact( idx, 'title', value );
									},
								} ),
								el( TextControl, {
									label: 'Pilar ' + ( idx + 1 ) + ' — Texto',
									value: fact.text || '',
									onChange: function ( value ) {
										updateFact( idx, 'text', value );
									},
								} ),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'link',
										onClick: function () {
											removeFact( idx );
										},
									},
									'Quitar pilar'
								)
							);
						} ),
						el(
							Button,
							{ variant: 'secondary', onClick: addFact },
							'Agregar pilar'
						)
					),
					el(
						PanelBody,
						{ title: 'Fotografía de planta y pie de foto', initialOpen: false },
						el(
							MediaUploadCheck,
							null,
							el( MediaUpload, {
								onSelect: function ( media ) {
									setAttributes( {
										heroImageId: media.id || 0,
										heroImageUrl: media.url || '',
										heroImageAlt: media.alt || attributes.heroImageAlt,
									} );
								},
								allowedTypes: [ 'image' ],
								value: attributes.heroImageId,
								render: function ( obj ) {
									return el(
										'div',
										{ style: { display: 'flex', gap: '8px', marginBottom: '12px', flexWrap: 'wrap' } },
										el(
											Button,
											{ variant: 'secondary', onClick: obj.open },
											attributes.heroImageId ? 'Cambiar fotografía' : 'Elegir de biblioteca'
										),
										attributes.heroImageId > 0 &&
											el(
												Button,
												{
													variant: 'link',
													isDestructive: true,
													onClick: function () {
														setAttributes( { heroImageId: 0, heroImageUrl: '' } );
													},
												},
												'Usar foto por defecto'
											)
									);
								},
							} )
						),
						textField( 'Texto alternativo (alt)', 'heroImageAlt', attributes, setAttributes ),
						textField( 'Título del recuadro inferior', 'captionTitle', attributes, setAttributes ),
						textField( 'Texto del recuadro inferior', 'captionText', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Tarjeta Súper Rollito', initialOpen: false },
						el( ToggleControl, {
							label: 'Mostrar tarjeta destacada',
							checked: attributes.showRollitoChip,
							onChange: function ( value ) {
								setAttributes( { showRollitoChip: value } );
							},
						} ),
						attributes.showRollitoChip &&
							el(
								Fragment,
								null,
								textField( 'Título', 'rollitoChipTitle', attributes, setAttributes ),
								textField( 'Texto', 'rollitoChipText', attributes, setAttributes ),
								textField( 'URL destino', 'rollitoChipUrl', attributes, setAttributes )
							)
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/hero-editorial',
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

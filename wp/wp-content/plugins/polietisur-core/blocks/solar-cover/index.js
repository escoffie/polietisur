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

	registerBlockType( 'polietisur/solar-cover', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var commitments = Array.isArray( attributes.commitments ) ? attributes.commitments : [];

			function updateCommitment( index, value ) {
				var next = commitments.map( function ( item, i ) {
					return i === index ? value : item;
				} );
				setAttributes( { commitments: next } );
			}

			function addCommitment() {
				setAttributes( {
					commitments: commitments.concat( [ 'Nuevo compromiso ambiental.' ] ),
				} );
			}

			function removeCommitment( index ) {
				setAttributes( {
					commitments: commitments.filter( function ( _, i ) {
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
						el( ToggleControl, {
							label: 'Espaciado compacto',
							checked: attributes.compact !== false,
							onChange: function ( value ) {
								setAttributes( { compact: value } );
							},
						} ),
						el( ToggleControl, {
							label: 'Efecto parallax al desplazar',
							checked: attributes.enableParallax !== false,
							onChange: function ( value ) {
								setAttributes( { enableParallax: value } );
							},
						} )
					),
					el(
						PanelBody,
						{ title: 'Contenido', initialOpen: false },
						textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
						textField( 'Título', 'title', attributes, setAttributes ),
						textField( 'Descripción', 'description', attributes, setAttributes, true )
					),
					el(
						PanelBody,
						{ title: 'Fotografía de fondo', initialOpen: false },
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
						textField( 'Texto alternativo (alt)', 'imageAlt', attributes, setAttributes )
					),
					el(
						PanelBody,
						{ title: 'Lista de compromisos (' + commitments.length + ')', initialOpen: false },
						commitments.map( function ( item, idx ) {
							return el(
								'div',
								{
									key: idx,
									style: {
										marginBottom: '12px',
										paddingBottom: '10px',
										borderBottom: '1px solid #e2e8f0',
									},
								},
								el( TextareaControl, {
									label: 'Compromiso ' + ( idx + 1 ),
									value: item || '',
									onChange: function ( value ) {
										updateCommitment( idx, value );
									},
								} ),
								el(
									Button,
									{
										isDestructive: true,
										variant: 'link',
										onClick: function () {
											removeCommitment( idx );
										},
									},
									'Quitar compromiso'
								)
							);
						} ),
						el( Button, { variant: 'secondary', onClick: addCommitment }, 'Agregar compromiso' )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/solar-cover',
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

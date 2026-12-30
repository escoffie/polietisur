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
	var Button = wp.components.Button;
	var ServerSideRender = wp.serverSideRender;

	function textField( label, key, attributes, setAttributes, multiline, help ) {
		var Control = multiline ? TextareaControl : TextControl;
		var props = {
			label: label,
			value: attributes[ key ] || '',
			onChange: function ( value ) {
				var update = {};
				update[ key ] = value;
				setAttributes( update );
			},
		};
		if ( help ) {
			props.help = help;
		}
		return el( Control, props );
	}

	function stringListPanel( panelTitle, attrKey, itemLabel, addLabel, defaultValue, multiline, attributes, setAttributes ) {
		var list = Array.isArray( attributes[ attrKey ] ) ? attributes[ attrKey ] : [];

		function updateEntry( idx, value ) {
			var next = list.map( function ( entry, i ) {
				return i === idx ? value : entry;
			} );
			var update = {};
			update[ attrKey ] = next;
			setAttributes( update );
		}

		function addEntry() {
			var update = {};
			update[ attrKey ] = list.concat( [ defaultValue ] );
			setAttributes( update );
		}

		function removeEntry( idx ) {
			var update = {};
			update[ attrKey ] = list.filter( function ( _, i ) {
				return i !== idx;
			} );
			setAttributes( update );
		}

		var Control = multiline ? TextareaControl : TextControl;

		return el(
			PanelBody,
			{ title: panelTitle + ' (' + list.length + ')', initialOpen: false },
			list.map( function ( entry, idx ) {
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
					el( Control, {
						label: itemLabel + ' ' + ( idx + 1 ),
						value: entry || '',
						onChange: function ( value ) {
							updateEntry( idx, value );
						},
					} ),
					el(
						Button,
						{
							isDestructive: true,
							variant: 'link',
							onClick: function () {
								removeEntry( idx );
							},
						},
						'Quitar'
					)
				);
			} ),
			el( Button, { variant: 'secondary', onClick: addEntry }, addLabel )
		);
	}

	registerBlockType( 'polietisur/about-sections', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps( { className: 'alignfull' } );
			var variant = attributes.variant || 'hero';

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Variante', initialOpen: true },
						el( SelectControl, {
							label: 'Sección de Nosotros',
							value: variant,
							options: [
								{ label: 'Encabezado e identidad', value: 'hero' },
								{ label: 'Filosofía, Misión y Visión', value: 'manifesto-purpose' },
								{ label: 'Tarjeta de comunidad (Facebook)', value: 'social-card' },
							],
							onChange: function ( value ) {
								setAttributes( { variant: value } );
							},
						} )
					),
					variant === 'hero' &&
						el(
							Fragment,
							null,
							el(
								PanelBody,
								{ title: 'Encabezado', initialOpen: false },
								textField( 'Migas — Inicio', 'breadcrumbHome', attributes, setAttributes ),
								textField( 'Migas — Página actual', 'breadcrumbCurrent', attributes, setAttributes ),
								textField( 'Etiqueta superior', 'eyebrow', attributes, setAttributes ),
								textField( 'Título principal (H1)', 'title', attributes, setAttributes ),
								textField( 'Descripción', 'lead', attributes, setAttributes, true )
							),
							stringListPanel(
								'Etiquetas rápidas',
								'metaPills',
								'Etiqueta',
								'Agregar etiqueta',
								'Nueva etiqueta',
								false,
								attributes,
								setAttributes
							),
							el(
								PanelBody,
								{ title: 'Tarjeta de identidad y diferenciadores', initialOpen: false },
								textField(
									'Dirección corta (opcional)',
									'addressOverride',
									attributes,
									setAttributes,
									false,
									'Si queda vacío se sincroniza desde Ajustes → Polietisur.'
								)
							),
							stringListPanel(
								'Diferenciadores',
								'differentiators',
								'Diferenciador',
								'Agregar diferenciador',
								'Nuevo punto diferenciador.',
								true,
								attributes,
								setAttributes
							)
						),
					variant === 'manifesto-purpose' &&
						el(
							Fragment,
							null,
							el(
								PanelBody,
								{ title: 'Filosofía (Manifiesto)', initialOpen: false },
								textField( 'Etiqueta superior', 'manifestoEyebrow', attributes, setAttributes ),
								textField( 'Cita', 'manifestoQuote', attributes, setAttributes, true )
							),
							el(
								PanelBody,
								{ title: 'Misión', initialOpen: false },
								textField( 'Etiqueta', 'missionTag', attributes, setAttributes ),
								textField( 'Título', 'missionTitle', attributes, setAttributes ),
								textField( 'Texto', 'missionText', attributes, setAttributes, true )
							),
							el(
								PanelBody,
								{ title: 'Visión', initialOpen: false },
								textField( 'Etiqueta', 'visionTag', attributes, setAttributes ),
								textField( 'Título', 'visionTitle', attributes, setAttributes ),
								textField( 'Texto', 'visionText', attributes, setAttributes, true )
							)
						),
					variant === 'social-card' &&
						el(
							PanelBody,
							{ title: 'Tarjeta de comunidad', initialOpen: false },
							textField( 'Etiqueta superior', 'socialEyebrow', attributes, setAttributes ),
							textField( 'Título', 'socialTitle', attributes, setAttributes ),
							textField( 'Descripción', 'socialText', attributes, setAttributes, true ),
							textField( 'Texto del botón', 'socialButtonLabel', attributes, setAttributes ),
							textField(
								'URL de Facebook (opcional)',
								'socialUrlOverride',
								attributes,
								setAttributes,
								false,
								'Si queda vacío se sincroniza desde Ajustes → Polietisur.'
							)
						)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'polietisur/about-sections',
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

( function( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	const el = element.createElement;
	const { registerBlockType } = blocks;
	const { InspectorControls, MediaUpload, MediaUploadCheck } = blockEditor;
	const { PanelBody, SelectControl, ColorPalette, TextControl, TextareaControl, Button } = components;
	const { __ } = i18n;

	// Available color palette
	const colorPalette = [
		{name: 'Grey/G50',       color: '#E9E9E9'},
		{name: 'Grey/G60',       color: '#CDCECA'},
		{name: 'Grey/G75',       color: '#A4A4A4'},
		{name: 'Grey/G100',      color: '#7E7E7E'},
		{name: 'Grey/G200',      color: '#474747'},
		{name: 'Grey/G300',      color: '#2E2E2E'},
		{name: 'Grey/G400',      color: '#212121'},
		{name: 'Grey/G500',      color: '#141414'},
		{name: 'Surface/BG',     color: '#F3F4F1'},
		{name: 'Surface/White',  color: '#FFFFFF'},
		{name: 'Surface/Darker', color: '#EDEBE7'},
		{name: 'Surface/Dark',   color: '#E5E1DA'},
		{name: 'Surface/Ligher', color: '#F9F9F9'},
	];

	registerBlockType( 'vk-custom-blocks/card-item', {
		title: __( 'Card Item', 'vk-custom-blocks' ),
		description: __( 'A single card item with customizable layout and styling', 'vk-custom-blocks' ),
		icon: 'id-alt',
		category: 'formatting',
		parent: [ 'vk-custom-blocks/cards-list' ],
		keywords: [ __( 'card' ), __( 'item' ) ],

		attributes: {
			layout: {
				type: 'string',
				default: 'text-only',
			},
			gridSize: {
				type: 'number',
				default: 4,
			},
			backgroundColor: {
				type: 'string',
				default: '#FFFFFF',
			},
			title: {
				type: 'string',
			},
			titleTag: {
				type: 'string',
				default: 'h3',
			},
			titleColor: {
				type: 'string',
			},
			description: {
				type: 'string',
			},
			descriptionColor: {
				type: 'string',
			},
			imageId: {
				type: 'number',
			},
			imageUrl: {
				type: 'string',
			},
			buttonTitle: {
				type: 'string',
			},
			buttonUrl: {
				type: 'string',
			},
		},

		supports: {
			html: false,
			reusable: false,
		},

		edit: function( props ) {
			const { attributes, setAttributes } = props;
			const {
				layout,
				gridSize,
				title,
				titleTag,
				description,
				imageId,
				imageUrl,
				buttonTitle,
				buttonUrl
			} = attributes;

			const layoutClass = 'card-item-layout-' + layout;

			const customPalette = ( fname, title = '' ) => el( 'div', { style: { marginBottom: '12px' } },
				el( 'label', { style: { display: 'block', marginBottom: '8px', fontWeight: '500' } },
					title ? title : __( 'Color', 'vk-custom-blocks' )
				),
				el( ColorPalette, {
					colors: colorPalette,
					value: attributes[fname],
					disableCustomColors: true,
					disableAlpha: true,
					onChange: function( value ) {
						let update = {};
						update[fname] = value;
						setAttributes( update )
					}
				} )
			);

			return [
				el(
					InspectorControls,
					{ key: 'inspector' },
					el(
						PanelBody,
						{
							title: __( 'Card Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( SelectControl, {
							label: __( 'Layout', 'vk-custom-blocks' ),
							value: layout,
							options: [
								{ label: __( 'Text Only', 'vk-custom-blocks' ), value: 'text-only' },
								{ label: __( 'Text + Image Right', 'vk-custom-blocks' ), value: 'image-right' },
								{ label: __( 'Text + Image Bottom', 'vk-custom-blocks' ), value: 'image-bottom' },
							],
							onChange: function( layout ) { setAttributes( { layout } ) },
						} ),
						el( SelectControl, {
							label: __( 'Grid Size', 'vk-custom-blocks' ),
							value: gridSize,
							options: [
								{ label: __( '4/12 (33%)', 'vk-custom-blocks' ), value: 4 },
								{ label: __( '6/12 (50%)', 'vk-custom-blocks' ), value: 6 },
								{ label: __( '8/12 (66%)', 'vk-custom-blocks' ), value: 8 },
							],
							onChange: function( value ) { setAttributes( { gridSize: parseInt( value ) } ) }
						} ),
						customPalette( 'backgroundColor' )
					),
					el(
						PanelBody,
						{
							title: __( 'Card Title Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( TextControl, {
							label: __( 'Text', 'vk-custom-blocks' ),
							type: 'text',
							value: title,
							onChange: function( title ) { setAttributes( { title } ) },
						} ),
						el( SelectControl, {
							label: __( 'Text Tag', 'vk-custom-blocks' ),
							value: titleTag,
							options: [
								{ label: __( 'H2', 'vk-custom-blocks' ), value: 'h2' },
								{ label: __( 'H3', 'vk-custom-blocks' ), value: 'h3' },
								{ label: __( 'H4', 'vk-custom-blocks' ), value: 'h4' },
							],
							onChange: function( titleTag ) { setAttributes( { titleTag } ) }
						} ),
						customPalette( 'titleColor' )
					),
					el(
						PanelBody,
						{
							title: __( 'Card Description Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( TextareaControl, {
							label: __( 'Card description', 'vk-custom-blocks' ),
							type: 'text',
							value: description,
							onChange: function( description ) { setAttributes( { description } ) },
						} ),
						customPalette( 'descriptionColor' )
					),
					(layout !== 'text-only' && el(
						PanelBody,
						{
							title: __( 'Card Image Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( 'div', { style: { marginBottom: '12px' } },
							el( 'label', { style: { display: 'block', marginBottom: '8px', fontWeight: '500' } },
								__( 'Media Upload', 'vk-custom-blocks' )
							),
							el(
								MediaUploadCheck,
								null,
								el( MediaUpload, {
									onSelect: ( media ) => { setAttributes({imageId: media.id, imageUrl: media.url}) },
									allowedTypes: ['image'],
									value: imageId,
									render: ( { open } ) =>
										imageUrl
										? el(
											'img',
											{
												src: imageUrl,
												onClick: open,
											}
										)
										: el(
											Button,
											{
												onClick: open,
												isPrimary: true
											},
											'Choose image'
										)
								})
							),
							(imageUrl &&
								el( Button,
									{
										isDestructive: true,
										onClick: () => setAttributes({imageId: null, imageUrl: ''})
									},
									'Reset image'
								)
							)
						),
					)),
					el(
						PanelBody,
						{
							title: __( 'Card Button Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( TextControl, {
							label: __( 'Button Title', 'vk-custom-blocks' ),
							type: 'text',
							value: buttonTitle,
							onChange: function( buttonTitle ) { setAttributes( { buttonTitle } ) },
						} ),
						el( TextControl, {
							label: __( 'Button URL', 'vk-custom-blocks' ),
							type: 'text',
							value: buttonUrl,
							onChange: function( buttonUrl ) { setAttributes( { buttonUrl } ) },
						} ),
					),
				),
				el( serverSideRender, {
					block: 'vk-custom-blocks/card-item',
					attributes: attributes
				} )
			];
		},

		save: function( props ) {
			return el( '', null );
		},
	} );

	// Add custom styles to block wrapper in editor
	if ( window.wp.hooks ) {
		window.wp.hooks.addFilter(
			'editor.BlockListBlock',
			'vk-custom-blocks/card-item-wrapper-props',
			function( BlockListBlock ) {
				return function( props ) {
					if ( props.name !== 'vk-custom-blocks/card-item' ) {
						return el( BlockListBlock, props );
					}

					const { attributes } = props;
					const gridSize = attributes.gridSize || 4;

					if ( ! props.wrapperProps ) {
						props.wrapperProps = {};
					}
					if ( ! props.wrapperProps.style ) {
						props.wrapperProps.style = {};
					}

					props.wrapperProps.style['--var-vk-custom-blocks-card-col'] = gridSize;

					return el( BlockListBlock, props );
				};
			}
		);
	}

} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, wp.serverSideRender );

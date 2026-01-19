( function( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	const el = element.createElement;
	const { registerBlockType } = blocks;
	const { InspectorControls, InnerBlocks, useBlockProps } = blockEditor;
	const { PanelBody, TextControl } = components;
	const { __ } = i18n;

	registerBlockType( 'vk-custom-blocks/cards-list', {
		title: __( 'Cards List', 'vk-custom-blocks' ),
		description: __( 'A Gutenberg block for displaying a list of cards', 'vk-custom-blocks' ),
		icon: 'grid-view',
		category: 'formatting',
		keywords: [ __( 'cards' ), __( 'list' ), __( 'grid' ) ],

		attributes: {
			title: {
				type: 'string',
				default: '',
			},
			gap: {
				type: 'number',
				default: 16,
			},
		},

		supports: {
			align: ['wide', 'full'],
			html: false,
		},

		edit: function( props ) {
			const { attributes, setAttributes, clientId } = props;
			const { title, gap } = attributes;

			const blockCount = wp.data.useSelect((select) => select('core/block-editor').getBlockCount(clientId), [clientId]);

			element.useEffect( () => {
				if ( blockCount <= 3 ) {
					wp.data
						.dispatch( 'core/block-editor' )
						.updateBlockAttributes( clientId, {
							lock: { remove: true },
						} );
				}
			}, [ blockCount ] );

			return [
				el(
					InspectorControls,
					{ key: 'inspector' },
					el(
						PanelBody,
						{
							title: __( 'Cards List Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( TextControl, {
							label: __( 'Block title', 'vk-custom-blocks' ),
							type: 'text',
							value: title,
							onChange: function( title ) { setAttributes( { title } ) },
						} ),
						el( TextControl, {
							label: __( 'Gap (px)', 'vk-custom-blocks' ),
							type: 'number',
							value: gap,
							onChange: function( value ) {
								setAttributes( { gap: parseInt( value ) || 16 } );
							},
							min: 0,
							max: 100,
						} )
					)
				),
				el( 'div',
					{
						className: 'vkcb-cards-list-block',
					},
					(title && el( 'h2',
						{},
						title
					)),
					el( 'ul',
						{
							className: 'vkcb-cards-list',
							style: {
								'--var-vk-custom-blocks-gap': gap + 'px',
							},
						},
						el( PanelBody,
							{
								title: __( "Inner blocks", "trx_addons" ),
								className: 'wp-inner-blocks vkcb-wp-inner-blocks',
							},
							el( InnerBlocks,
								{
									allowedBlocks: [ 'vk-custom-blocks/card-item' ],
									renderAppender: blockCount < 12 ? InnerBlocks.ButtonBlockAppender : false,
									template: [
										[ 'vk-custom-blocks/card-item', {
											backgroundColor: '#E9E9E9',
											layout: 'image-bottom',
											gridSize: 4,
											title: __( 'Card title', 'vk-custom-blocks' ),
											description: __( 'Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make', 'vk-custom-blocks' )
										} ],
										[ 'vk-custom-blocks/card-item', {
											backgroundColor: '#E9E9E9',
											layout: 'image-bottom',
											gridSize: 4,
											title: __( 'Card title', 'vk-custom-blocks' ),
											description: __( 'Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make', 'vk-custom-blocks' )
										} ],
										[ 'vk-custom-blocks/card-item', {
											backgroundColor: '#E9E9E9',
											layout: 'image-bottom',
											gridSize: 4,
											title: __( 'Card title', 'vk-custom-blocks' ),
											description: __( 'Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make', 'vk-custom-blocks' )
										} ]
									]
								}
							)
						)
					),
				)
			];
		},

		save: function( props ) {
			if ( props.hasOwnProperty( 'innerBlocks' ) && props.innerBlocks.hasOwnProperty( 'length' ) ) {	// && props.innerBlocks.length
				var items = [];
				if ( props.innerBlocks && props.innerBlocks.length ) {
					for ( var i = 0; i < props.innerBlocks.length; i++ ) {
						if ( props.innerBlocks[i].name && props.innerBlocks[i].name.indexOf('core/') == -1 ) { 
							items.push( props.innerBlocks[i].attributes );
						}
					} 
				}
				props.attributes.items = items.length
					? JSON.stringify( items )
					: '';
			}
			return el( InnerBlocks.Content, {} );
		},
	} );

} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, wp.serverSideRender );

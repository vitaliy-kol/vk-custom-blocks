( function( blocks, element, blockEditor, components, i18n, serverSideRender ) {
	const el = element.createElement;
	const { registerBlockType } = blocks;
	const { InspectorControls, InnerBlocks, useBlockProps } = blockEditor;
	const { PanelBody, TextControl } = components;
	const { __ } = i18n;

	registerBlockType( 'vk-custom-blocks/properties', {
		title: __( 'Properties', 'vk-custom-blocks' ),
		icon: 'grid-view',
		category: 'formatting',
		keywords: [ __( 'cards' ), __( 'list' ), __( 'grid' ) ],

		attributes: {
			title: {
				type: 'string',
			},
			sortDefaultText: {
				type: 'string',
			},
			sortLowText: {
				type: 'string',
			},
			sortHighText: {
				type: 'string',
			},
			itemsFormat: {
				type: 'string',
			},
			moreButtonText: {
				type: 'string',
			},
			loadMoreText: {
				type: 'string',
			},
			postsPerPage: {
				type: 'number',
				default: 3,
			},
		},

		supports: {
			align: ['wide', 'full', 'vkcb'],
			html: false,
		},

		edit: function( props ) {
			const { attributes, setAttributes } = props;
			const {
				title,
				sortDefaultText,
				sortLowText,
				sortHighText,
				itemsFormat,
				moreButtonText,
				loadMoreText,
				postsPerPage
			} = attributes;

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
							label: __( 'Items Format', 'vk-custom-blocks' ),
							type: 'text',
							value: itemsFormat,
							onChange: function( itemsFormat ) { setAttributes( { itemsFormat } ) },
						} ),
						el( TextControl, {
							label: __( 'More Button Text', 'vk-custom-blocks' ),
							type: 'text',
							value: moreButtonText,
							onChange: function( moreButtonText ) { setAttributes( { moreButtonText } ) },
						} ),
						el( TextControl, {
							label: __( 'Load More Text', 'vk-custom-blocks' ),
							type: 'text',
							value: loadMoreText,
							onChange: function( loadMoreText ) { setAttributes( { loadMoreText } ) },
						} ),
						el( TextControl, {
							label: __( 'Posts Per Page', 'vk-custom-blocks' ),
							type: 'number',
							value: postsPerPage,
							onChange: function( postsPerPage ) { setAttributes( { postsPerPage: parseInt(postsPerPage) || 3 } ) },
						} ),
					),
					el(
						PanelBody,
						{
							title: __( 'Sort Settings', 'vk-custom-blocks' ),
							initialOpen: true,
						},
						el( TextControl, {
							label: __( 'Default Text', 'vk-custom-blocks' ),
							type: 'text',
							value: sortDefaultText,
							onChange: function( sortDefaultText ) { setAttributes( { sortDefaultText } ) },
						} ),
						el( TextControl, {
							label: __( 'Low Text', 'vk-custom-blocks' ),
							type: 'text',
							value: sortLowText,
							onChange: function( sortLowText ) { setAttributes( { sortLowText } ) },
						} ),
						el( TextControl, {
							label: __( 'High Text', 'vk-custom-blocks' ),
							type: 'text',
							value: sortHighText,
							onChange: function( sortHighText ) { setAttributes( { sortHighText } ) },
						} ),
					)
				),
				el( serverSideRender, {
					block: 'vk-custom-blocks/properties',
					attributes: attributes
				} )
			];
		},

		save: function( props ) {
			return el( null, {} );
		},
	} );

} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.i18n, wp.serverSideRender );

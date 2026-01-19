<?php
namespace VKCustomBlocks\CPT;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Base {
	/**
	 * post_type
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $post_type = '';

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_post_type' ) );
	}

	/**
	 * register_post_type
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_post_type() {}

	/**
	 * get_cpt_register_obj
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_cpt_register_obj( $cpt_title, $cpt_titles, $supports = array() ) {
		return array(
			'label' => sprintf( esc_html__( '%s', 'vk-custom-blocks' ), $cpt_titles ),
			'labels' => array(
				'name'                     => sprintf( esc_html__( '%s', 'vk-custom-blocks' ), $cpt_titles ),
				'singular_name'            => sprintf( esc_html__( '%s', 'vk-custom-blocks' ), $cpt_title ),
				'add_new'                  => sprintf( esc_html__( 'Add New', 'vk-custom-blocks' ), ),
				'add_new_item'             => sprintf( esc_html__( 'Add %s', 'vk-custom-blocks' ), $cpt_title ),
				'edit_item'                => sprintf( esc_html__( 'Edit %s', 'vk-custom-blocks' ), $cpt_title ),
				'new_item'                 => sprintf( esc_html__( 'New %s', 'vk-custom-blocks' ), $cpt_title ),
				'view_item'                => sprintf( esc_html__( 'View %s', 'vk-custom-blocks' ), $cpt_title ),
				'view_items'               => sprintf( esc_html__( 'View %s', 'vk-custom-blocks' ), $cpt_titles ),
				'search_items'             => sprintf( esc_html__( 'Search %s', 'vk-custom-blocks' ), $cpt_titles ),
				'not_found'                => sprintf( esc_html__( 'No %s found.', 'vk-custom-blocks' ), $cpt_titles ),
				'not_found_in_trash'       => sprintf( esc_html__( 'No %s found in Trash.', 'vk-custom-blocks' ), $cpt_titles ),
				'parent_item_colon'        => sprintf( esc_html__( 'Parent %s:', 'vk-custom-blocks' ), $cpt_titles ),
				'all_items'                => sprintf( esc_html__( 'All %s', 'vk-custom-blocks' ), $cpt_titles ),
				'archives'                 => sprintf( esc_html__( '%s Archives', 'vk-custom-blocks' ), $cpt_title ),
				'attributes'               => sprintf( esc_html__( '%s Attributes', 'vk-custom-blocks' ), $cpt_title ),
				'insert_into_item'         => sprintf( esc_html__( 'Insert into %s', 'vk-custom-blocks' ), $cpt_title ),
				'uploaded_to_this_item'    => sprintf( esc_html__( 'Uploaded to this %s', 'vk-custom-blocks' ), $cpt_title ),
				'featured_image'           => sprintf( esc_html__( 'Featured Image', 'vk-custom-blocks' ), ),
				'set_featured_image'       => sprintf( esc_html__( 'Set featured image', 'vk-custom-blocks' ), ),
				'remove_featured_image'    => sprintf( esc_html__( 'Remove featured image', 'vk-custom-blocks' ), ),
				'use_featured_image'       => sprintf( esc_html__( 'Use as featured image', 'vk-custom-blocks' ), ),
				'menu_name'                => sprintf( esc_html__( '%s', 'vk-custom-blocks' ), $cpt_titles ),
				'filter_items_list'        => sprintf( esc_html__( 'Filter %s list', 'vk-custom-blocks' ), $cpt_title ),
				'filter_by_date'           => sprintf( esc_html__( 'Filter by date', 'vk-custom-blocks' ), ),
				'items_list_navigation'    => sprintf( esc_html__( '%s list navigation', 'vk-custom-blocks' ), $cpt_titles ),
				'items_list'               => sprintf( esc_html__( '%s list', 'vk-custom-blocks' ), $cpt_titles ),
				'item_published'           => sprintf( esc_html__( '%s published.', 'vk-custom-blocks' ), $cpt_title ),
				'item_published_privately' => sprintf( esc_html__( '%s published privately.', 'vk-custom-blocks' ), $cpt_title ),
				'item_reverted_to_draft'   => sprintf( esc_html__( '%s reverted to draft.', 'vk-custom-blocks' ), $cpt_title ),
				'item_scheduled'           => sprintf( esc_html__( '%s scheduled.', 'vk-custom-blocks' ), $cpt_title ),
				'item_updated'             => sprintf( esc_html__( '%s updated.', 'vk-custom-blocks' ), $cpt_title ),
				'item_link'                => sprintf( esc_html__( '%s Link', 'vk-custom-blocks' ), $cpt_title ),
				'item_link_description'    => sprintf( esc_html__( 'A link to an %s', 'vk-custom-blocks' ), $cpt_title ),
			),
			'supports' => array_merge( array( 'title', 'editor', 'custom-fields', 'revision', 'thumbnail', 'excerpt' ), $supports ),
			'public' => true,
			'publicly_queryable' => true,
			'show_ui' => true,
			'show_in_rest' => true,
			'show_in_menu' => true,
			'hierarchical' => false,
			'exclude_from_search' => false,
		);
	}
}

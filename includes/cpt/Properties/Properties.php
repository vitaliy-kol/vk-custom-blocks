<?php
namespace VKCustomBlocks\CPT\Properties;

use VKCustomBlocks\CPT\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Properties class
 */
class Properties extends Base {

	/**
	 * post_type
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $post_type = 'properties';

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		parent::__construct();
		add_action( 'acf/init', array( $this, 'register_acf_fields' ) );
		add_action( 'acf/init', array( $this, 'register_acf_options_page' ) );
	}

	/**
	 * register_post_type
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_post_type() {
		register_post_type(
			$this->post_type,
			$this->get_cpt_register_obj(
				'Properties',
				'Properties'
			)
		);
	}

	/**
	 * register_acf_fields
	 *
	 * Register ACF custom fields for properties post type
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_acf_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'                   => 'group_properties_details',
				'title'                 => 'Property Details',
				'fields'                => array(
					array(
						'key'               => 'field_property_price',
						'label'             => 'Price',
						'name'              => 'property_price',
						'type'              => 'number',
						'required'          => 1,
						'default_value'     => '',
						'placeholder'       => '0',
						'min'               => 0,
						'step'              => 1,
					),
					array(
						'key'               => 'field_property_address',
						'label'             => 'Address',
						'name'              => 'property_address',
						'type'              => 'text',
						'required'          => 1,
						'default_value'     => '',
						'placeholder'       => '',
					),
					array(
						'key'               => 'field_property_area',
						'label'             => 'Area (sqm)',
						'name'              => 'property_area',
						'type'              => 'number',
						'required'          => 1,
						'default_value'     => '',
						'placeholder'       => '0',
						'min'               => 0,
						'step'              => 0.01,
					),
					array(
						'key'               => 'field_property_rooms',
						'label'             => 'Number of Rooms',
						'name'              => 'property_rooms',
						'type'              => 'number',
						'required'          => 1,
						'default_value'     => '',
						'placeholder'       => '0',
						'min'               => 0,
						'step'              => 1,
					),
					array(
						'key'               => 'field_property_floor',
						'label'             => 'Floor',
						'name'              => 'property_floor',
						'type'              => 'text',
						'required'          => 0,
						'default_value'     => '',
						'placeholder'       => '',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => $this->post_type,
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'active'                => true,
				'description'           => '',
			)
		);
	}

	/**
	 * register_acf_options_page
	 *
	 * Register ACF options page for properties settings
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_acf_options_page() {
		if ( ! function_exists( 'acf_add_options_page' ) || ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		// Add options page
		acf_add_options_page(
			array(
				'page_title' => 'Properties Settings',
				'menu_title' => 'Properties Settings',
				'menu_slug'  => $this->post_type . '-settings',
				'capability' => 'manage_options',
				'parent_slug' => 'edit.php?post_type=' . $this->post_type,
				'position'   => false,
				'icon_url'   => false,
			)
		);

		// Add fields to options page
		acf_add_local_field_group(
			array(
				'key'                   => 'group_properties_settings',
				'title'                 => 'Properties General Settings',
				'fields'                => array(
					array(
						'key'               => 'field_properties_currency',
						'label'             => 'Currency',
						'name'              => 'properties_currency',
						'type'              => 'text',
						'required'          => 1,
						'default_value'     => '$',
					),
					array(
						'key'               => 'field_properties_area_units',
						'label'             => 'Area Units',
						'name'              => 'properties_area_units',
						'type'              => 'text',
						'required'          => 0,
						'default_value'     => '',
					),
					array(
						'key'               => 'field_properties_rooms_units',
						'label'             => 'Rooms Units',
						'name'              => 'properties_rooms_units',
						'type'              => 'text',
						'required'          => 0,
						'default_value'     => '',
					),
					array(
						'key'               => 'field_properties_floors_units',
						'label'             => 'Floors Units',
						'name'              => 'properties_floors_units',
						'type'              => 'text',
						'required'          => 0,
						'default_value'     => '',
					),
				),
				'location'              => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => $this->post_type . '-settings',
						),
					),
				),
				'menu_order'            => 0,
				'position'              => 'normal',
				'style'                 => 'default',
				'label_placement'       => 'top',
				'instruction_placement' => 'label',
				'hide_on_screen'        => '',
				'active'                => true,
				'description'           => '',
			)
		);
	}
}
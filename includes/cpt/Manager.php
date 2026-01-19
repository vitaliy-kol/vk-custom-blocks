<?php
namespace VKCustomBlocks\CPT;

use VKCustomBlocks\CPT\{
	Properties\Properties
};

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VK_CUSTOM_BLOCKS_DIR_CPT', 'includes/cpt/' );

class Manager {
	/**
	 * cpt_list
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $cpt_list = array();

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		$this->add_cpt( Properties::class );
	}

	/**
	 * add_cpt
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function add_cpt( $popup_class ) {
		$instance = new $popup_class();
		if ( property_exists( $instance, 'name' ) && ! empty( $instance->name ) ) {
			$this->cpt_list[ $instance->name ] = $instance;
		}
	}
}
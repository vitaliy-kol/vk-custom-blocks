<?php
namespace VKCustomBlocks\Blocks;

use VKCustomBlocks\Blocks\{
	CardsList\CardsListBlock,
	CardsList\CardItemBlock,

	Properties\PropertiesBlock
};

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VK_CUSTOM_BLOCKS_DIR_BLOCKS', 'includes/blocks/' );

class Manager {
	/**
	 * gb_blocks
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $gb_blocks = array();

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		$this->add_gb_block( CardsListBlock::class );
		$this->add_gb_block( CardItemBlock::class );

		$this->add_gb_block( PropertiesBlock::class );
	}

	/**
	 * add_gb_block
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function add_gb_block( $popup_class ) {
		$instance = new $popup_class();
		if ( property_exists( $instance, 'name' ) && ! empty( $instance->name ) ) {
			$this->gb_blocks[ $instance->name ] = $instance;
		}
	}
}
<?php
namespace VKCustomBlocks\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

abstract class Base {
	/**
	 * Block name
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $name;

	/**
	 * Block attributes
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $attributes = array();

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Register block
	 *
	 * @since 1.0.0
	 * @access public
	 */
	abstract public function register_block();

	/**
	 * Get block title
	 *
	 * @since 1.0.0
	 * @access public
	 */
	abstract public function get_title();

	/**
	 * Get block description
	 *
	 * @since 1.0.0
	 * @access public
	 */
	abstract public function get_desc();

	/**
	 * Get block attributes
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_attributes() {
		return $this->attributes;
	}

	/**
	 * Enqueue block assets
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function enqueue_assets() {}

	/**
	 * Render callback
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function render_callback( $attributes, $content ) {
		return $content;
	}
}

<?php
namespace VKCustomBlocks;

use VKCustomBlocks\Blocks\Manager as BlocksManager;
use VKCustomBlocks\CPT\Manager as CPTManager;
use VKCustomBlocks\Theme\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vit-Koly Custom Blocks plugin.
 *
 * The main plugin handler class is responsible for initializing Vit-Koly Custom Blocks.
 * The class registers and all the components required to run the plugin.
 *
 * @since 1.0.0
 */
class Plugin {
	/**
	 * Instance.
	 *
	 * Holds the plugin instance.
	 *
	 * @since 1.0.0
	 * @access public
	 * @static
	 *
	 * @var Plugin
	 */
	public static $instance = null;

	/**
	 * blocks
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $blocks = null;

	/**
	 * cpt
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $cpt = null;

	/**
	 * theme
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $theme = null;

	/**
	 * Clone.
	 *
	 * Disable class cloning and throw an error on object clone.
	 *
	 * The whole idea of the singleton design pattern is that there is a single
	 * object. Therefore, we don't want the object to be cloned.
	 *
	 * @access public
	 * @since 1.0.0
	 */
	public function __clone() {
		// Cloning instances of the class is forbidden.
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Something went wrong.', 'trx-waas-wizard' ), '1.0.0' );
	}

	/**
	 * Wakeup.
	 *
	 * Disable unserializing of the class.
	 *
	 * @access public
	 * @since 1.0.0
	 */
	public function __wakeup() {
		// Unserializing instances of the class is forbidden.
		_doing_it_wrong( __FUNCTION__, esc_html__( 'Something went wrong.', 'trx-waas-wizard' ), '1.0.0' );
	}

	/**
	 * Instance.
	 *
	 * Ensures only one instance of the plugin class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 * @access public
	 * @static
	 *
	 * @return Plugin An instance of the class.
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();

			/**
			 * Vit-Koly Custom Blocks loaded.
			 *
			 * Fires when plugin was fully loaded and instantiated.
			 *
			 * @since 1.0.0
			 */
			do_action( 'vk_custom_blocks/loaded' );
		}

		return self::$instance;
	}

	/**
	 * Init.
	 *
	 * Initialize Plugin.
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function init() {

		if ( ! class_exists( 'Plugin' ) ) {
			$this->init_components();

			/**
			 * Plugin init.
			 *
			 * Fires on plugin init, after Vit-Koly Custom Blocks has finished loading but
			 * before any headers are sent.
			 *
			 * @since 1.0.0
			 */
			do_action( 'vk_custom_blocks/init' );
		}
	}

	/**
	 * Init components.
	 *
	 * Initialize Vit-Koly Custom Blocks components. Register actions, run setting developer.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function init_components() {
		$this->blocks = new BlocksManager();
		$this->cpt    = new CPTManager();
		$this->theme  = new Theme();
	}

	/**
	 * Register autoloader.
	 *
	 * Vit-Koly Custom Blocks autoloader loads all the classes needed to run the plugin.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function register_autoloader() {
		require VK_CUSTOM_BLOCKS_DIR . '/core/autoloader.php';
		Autoloader::run();
	}

	/**
	 * Plugin constructor.
	 *
	 * Initializing Vit-Koly Custom Blocks plugin.
	 *
	 * @since 1.0.0
	 * @access private
	 */
	private function __construct() {
		$this->register_autoloader();
		$this->init();
	}

	final public static function get_title() {
		return __( 'Vit-Koly Custom Blocks', 'trx-waas-wizard' );
	}
}

Plugin::instance();

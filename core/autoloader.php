<?php
namespace VKCustomBlocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Vit-Koly Custom Blocks autoloader.
 *
 * Vit-Koly Custom Blocks autoloader handler class is responsible for loading the different
 * classes needed to run the plugin.
 *
 * @since 1.0.0
 */
class Autoloader {

	/**
	 * Classes map.
	 *
	 * Maps plugin classes to file names.
	 *
	 * @since 1.0.0
	 * @access private
	 * @static
	 *
	 * @var array Classes used by plugin.
	 */
	private static $classes_map;

	/**
	 * Classes aliases.
	 *
	 * Maps plugin classes to aliases.
	 *
	 * @since 1.0.0
	 * @access private
	 * @static
	 *
	 * @var array Classes aliases.
	 */
	private static $classes_aliases;

	/**
	 * Run autoloader.
	 *
	 * Register a function as `__autoload()` implementation.
	 *
	 * @since 1.0.0
	 * @access public
	 * @static
	 */
	public static function run() {
		spl_autoload_register( [ __CLASS__, 'autoload' ] );
	}

	/**
	 * Get classes map.
	 *
	 * Retrieve the classes map.
	 * 
	 * @static
	 * 
	 * @since 1.0.0
	 * @access public
	 */
	public static function get_classes_map() {
		if ( ! self::$classes_map ) {
			self::init_classes_map();
		}
		return self::$classes_map;
	}

	private static function init_classes_map() {
		self::$classes_map = array(
			//blocks
			'Blocks\Manager' => 'includes/blocks/Manager.php',
			'Blocks\Base' => 'includes/blocks/Base.php',
			'Blocks\CardsList\CardsListBlock' => 'includes/blocks/CardsList/CardsListBlock.php',
			'Blocks\CardsList\CardItemBlock' => 'includes/blocks/CardsList/CardItemBlock.php',
			'Blocks\Properties\PropertiesBlock' => 'includes/blocks/Properties/PropertiesBlock.php',

			//cpt
			'CPT\Manager' => 'includes/cpt/Manager.php',
			'CPT\Base' => 'includes/cpt/Base.php',
			'CPT\Properties\Properties' => 'includes/cpt/Properties/Properties.php',

			//Theme
			'Theme\Theme' => 'includes/Theme/Theme.php',
		);
	}

	/**
	 * Normalize Class Name
	 *
	 * Used to convert control names to class name,
	 * a ucwords polyfill for php versions not supporting delimiter parameter
	 *
	 * @param $string
	 * @param string $delimiter
	 *
	 * @todo Remove once we bump minimum php version to 5.6
	 * 
	 * @since 1.0.0
	 * @access public
	 */
	private static function normalize_class_name( $string, $delimiter = ' ' ) {
		return str_replace( ' ', $delimiter, ucwords( str_replace( $delimiter, ' ', $string ) ) );
	}

	/**
	 * Load class.
	 *
	 * For a given class name, require the class file.
	 *
	 * @since 1.0.0
	 * @access private
	 * @static
	 *
	 * @param string $relative_class_name Class name.
	 */
	private static function load_class( $relative_class_name ) {
		$classes_map = self::get_classes_map();

		if ( isset( $classes_map[ $relative_class_name ] ) ) {			// Class name is alias: 'AiDeveloper' -> 'core'
			$filename = VK_CUSTOM_BLOCKS_DIR . $classes_map[ $relative_class_name ];
		} else {														// Class name contain relative path
			$filename = strtolower(
				preg_replace(
					[ '/([a-z])([A-Z])/', '/_/', '/\\\/' ],
					[ '$1-$2', '-', DIRECTORY_SEPARATOR ],
					$relative_class_name
				)
			);
			$filename = VK_CUSTOM_BLOCKS_DIR . $filename . '.php';
		}

		if ( ! is_readable( $filename ) ) {
			$filename = VK_CUSTOM_BLOCKS_DIR . $relative_class_name . '.php';
		}

		if ( ! is_readable( $filename ) ) {
			$filename = strtolower( $filename );
		}

		if ( is_readable( $filename ) ) {
			require $filename;
		}
	}

	/**
	 * Autoload.
	 *
	 * For a given class, check if it exist and load it.
	 *
	 * @since 1.0.0
	 * @access private
	 * @static
	 *
	 * @param string $class Class name.
	 */
	private static function autoload( $class ) {
		if ( 0 !== strpos( $class, __NAMESPACE__ . '\\' ) ) {
			return;
		}

		$relative_class_name = preg_replace( '/^' . __NAMESPACE__ . '\\\/', '', $class );

		$final_class_name = __NAMESPACE__ . '\\' . $relative_class_name;

		if ( ! class_exists( $final_class_name ) ) {
			self::load_class( $relative_class_name );
		}
	}
}

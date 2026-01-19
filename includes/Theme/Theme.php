<?php
namespace VKCustomBlocks\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Theme {
	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		add_filter( 'wp_theme_json_data_theme', array( $this, 'json_data_theme' ) );
	}

	/**
	 * json_data_theme
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function json_data_theme( $theme_json ) {
		$plugin_theme_json_path = VK_CUSTOM_BLOCKS_DIR . 'includes/Theme/Theme.json';
		if ( ! file_exists( $plugin_theme_json_path ) ) {
			return $theme_json;
		}
		$plugin_data = json_decode( file_get_contents( $plugin_theme_json_path ), true );
		if ( ! is_array( $plugin_data ) ) {
			return $theme_json;
		}
		$theme_json->update_with( $plugin_data );
		return $theme_json;
	}
}
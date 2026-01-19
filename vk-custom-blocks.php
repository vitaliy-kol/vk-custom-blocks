<?php
/**
 * Plugin Name: Vit-Koly Custom Blocks
 * Plugin URI: https://example.com
 * Description: Adds a custom Gutenberg block for displaying cards list
 * Version: 1.0.0
 * Author: Vitalii Kolesnyk
 * Author URI: https://example.com
 * License: GPL v2 or later
 * Text Domain: vk-custom-blocks
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define( 'VK_CUSTOM_BLOCKS_VERSION', '1.0.0' );

define( 'VK_CUSTOM_BLOCKS_FILE', __FILE__ );
define( 'VK_CUSTOM_BLOCKS_BASE', plugin_basename( VK_CUSTOM_BLOCKS_FILE ) );
define( 'VK_CUSTOM_BLOCKS_DIR', plugin_dir_path( VK_CUSTOM_BLOCKS_FILE ) );
define( 'VK_CUSTOM_BLOCKS_URL', plugins_url( '/', VK_CUSTOM_BLOCKS_FILE ) );

/**
 * Load Vit-Koly Custom Blocks textdomain.
 *
 * Load gettext translate for Vit-Koly Custom Blocks text domain.
 *
 * @since 1.0.0
 */
if ( ! function_exists( 'vk_custom_blocks_load_plugin_textdomain' ) ) {
	add_action( 'plugins_loaded', 'vk_custom_blocks_load_plugin_textdomain' );
	function vk_custom_blocks_load_plugin_textdomain() {
		static $loaded = false;
		if ( $loaded ) return true;
		$domain = 'vk-custom-blocks';
		if ( is_textdomain_loaded( $domain ) && !is_a( $GLOBALS['l10n'][ $domain ], 'NOOP_Translations' ) ) return true;
		$loaded = true;
		load_plugin_textdomain( $domain, false, VK_CUSTOM_BLOCKS_DIR . '/languages' );
	}
}

require VK_CUSTOM_BLOCKS_DIR . 'core/plugin.php';

// /**
//  * Enqueue Gutenberg block assets
//  */
// function vk_custom_blocks_enqueue_block_assets() {
//     // Register block editor script
//     wp_register_script(
//         'vk-custom-blocks-editor',
//         VK_CUSTOM_BLOCKS_URL . 'build/index.js',
//         array('wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n'),
//         VK_CUSTOM_BLOCKS_VERSION,
//         true
//     );

//     // Register block editor styles
//     wp_register_style(
//         'vk-custom-blocks-editor-style',
//         VK_CUSTOM_BLOCKS_URL . 'build/index.css',
//         array('wp-edit-blocks'),
//         VK_CUSTOM_BLOCKS_VERSION
//     );

//     // Register frontend styles (shared between ACF and Gutenberg blocks)
//     wp_register_style(
//         'vk-custom-blocks-style',
//         VK_CUSTOM_BLOCKS_URL . 'assets/css/cards-block.css',
//         array(),
//         VK_CUSTOM_BLOCKS_VERSION
//     );

//     // Register Gutenberg block
//     register_block_type('vk-custom-blocks/gutenberg-cards-list', array(
//         'editor_script' => 'vk-custom-blocks-editor',
//         'editor_style'  => 'vk-custom-blocks-editor-style',
//         'style'         => 'vk-custom-blocks-style',
//     ));
// }
// add_action('init', 'vk_custom_blocks_enqueue_block_assets');

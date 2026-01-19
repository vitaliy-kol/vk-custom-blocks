<?php
namespace VKCustomBlocks\Blocks\CardsList;

use VKCustomBlocks\Blocks\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardsListBlock extends Base {
	/**
	 * Block name
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $name = 'vk-custom-blocks/cards-list';

	/**
	 * Block attributes
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $attributes = array(
		'align' => array(
			'type'    => 'string',
			'default' => 'full',
		),
		'title' => array(
			'type'    => 'string',
			'default' => '',
		),
		'gap' => array(
			'type'    => 'number',
			'default' => 16,
		),
		// 'items' => array(
		// 	'type'    => 'string',
		// ),
	);

	/**
	 * Get block title
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_title() {
		return __( 'Cards List', 'vk-custom-blocks' );
	}

	/**
	 * Get block description
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_desc() {
		return __( 'A Gutenberg block for displaying a list of cards', 'vk-custom-blocks' );
	}

	/**
	 * Register block
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function register_block() {
		// Register block editor script
		wp_register_script(
			'vk-cards-list-block-editor',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'CardsList/CardsList.js',
			array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-editor', 'wp-components' ),
			VK_CUSTOM_BLOCKS_VERSION,
			true
		);

		// Register block frontend styles
		wp_register_style(
			'vk-cards-list-block-style',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'CardsList/CardsList.css',
			array(),
			VK_CUSTOM_BLOCKS_VERSION
		);

		// Register block editor styles
		wp_register_style(
			'vk-cards-list-block-editor-style',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'CardsList/editor.css',
			array( 'wp-edit-blocks' ),
			VK_CUSTOM_BLOCKS_VERSION
		);

		// Register the block
		register_block_type( $this->name, array(
			'editor_script'   => 'vk-cards-list-block-editor',
			'editor_style'    => 'vk-cards-list-block-editor-style',
			'style'           => 'vk-cards-list-block-style',
			'attributes'      => $this->get_attributes(),
			'render_callback' => array( $this, 'render_callback' ),
		) );
	}

	/**
	 * Render callback
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function render_callback( $attributes, $content ) {
		$class = array(
			'vkcb-cards-list-block',
			'align' . esc_attr( $attributes['align'] )
		);
		ob_start();
		?>
		<div class="<?php echo esc_attr(implode(' ', $class)); ?>" style="--var-vk-custom-blocks-gap: <?php echo $attributes['gap']; ?>px;">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2><?php echo $attributes['title']; ?></h2>
			<?php endif; ?>
			<ul class="vkcb-cards-list">
				<?php echo $content; ?>
			</ul>
		</div>
		<?php
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
}

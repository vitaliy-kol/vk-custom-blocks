<?php
namespace VKCustomBlocks\Blocks\CardsList;

use VKCustomBlocks\Blocks\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class CardItemBlock extends Base {
	/**
	 * Block name
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $name = 'vk-custom-blocks/card-item';

	/**
	 * Block attributes
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $attributes = array(
		'backgroundColor' => array(
			'type'    => 'string',
			'default' => '#FFFFFF',
		),
		'layout' => array(
			'type'    => 'string',
			'default' => 'text-only',
			'enum'    => array( 'text-only', 'image-right', 'image-bottom' ),
		),
		'gridSize' => array(
			'type'    => 'number',
			'default' => 4,
			'enum'    => array( 4, 6, 8 ),
		),
		'title' => array(
			'type'    => 'string',
		),
		'titleTag' => array(
			'type'    => 'string',
			'default' => 'h3',
		),
		'titleColor' => array(
			'type'    => 'string',
		),
		'description' => array(
			'type'    => 'string',
		),
		'descriptionColor' => array(
			'type'    => 'string',
		),
		'imageId' => array(
			'type'    => 'number',
		),
		'imageUrl' => array(
			'type'    => 'string',
		),
		'buttonTitle' => array(
			'type'    => 'string',
		),
		'buttonUrl' => array(
			'type'    => 'string',
		),
	);

	/**
	 * Get block title
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_title() {
		return __( 'Card Item', 'vk-custom-blocks' );
	}

	/**
	 * Get block description
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_desc() {
		return __( 'A single card item with customizable layout and styling', 'vk-custom-blocks' );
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
			'vk-card-item-block-editor',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'CardsList/CardItem.js',
			array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-editor', 'wp-components', 'wp-block-editor' ),
			VK_CUSTOM_BLOCKS_VERSION,
			true
		);

		// Register the block
		register_block_type( $this->name, array(
			'editor_script'   => 'vk-card-item-block-editor',
			'style'           => 'vk-cards-list-block-style',
			'attributes'      => $this->get_attributes(),
			'render_callback' => array( $this, 'render_callback' ),
			'parent'          => array( 'vk-custom-blocks/cards-list' ),
		) );
	}

	/**
	 * Render callback
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function render_callback( $attributes, $content ) {
		$style = array(
			'--var-vk-custom-blocks-card-col: ' . $attributes['gridSize'] . ';',
			'--var-vk-custom-blocks-card-bg: ' . $attributes['backgroundColor'] . ';'
		);
		if ( ! empty( $attributes['titleColor'] ) ) {
			$style[] = '--var-vk-custom-blocks-card-title-color: ' . $attributes['titleColor'] . ';';
		}
		if ( ! empty( $attributes['descriptionColor'] ) ) {
			$style[] = '--var-vk-custom-blocks-card-description-color: ' . $attributes['descriptionColor'] . ';';
		}

		$class = array(
			'card-item',
			'card-item-layout-' . $attributes['layout']
		);
		ob_start();
		?>
		<li
			class="<?php echo esc_attr(implode(' ', $class)); ?>"
			style="<?php echo esc_attr(implode('', $style)); ?>"
		>
			<div class="card-item-inner">
				<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['description'] ) || ! empty( $attributes['buttonTitle'] ) ) : ?>
					<div class="card-item-content">
						<?php if( ! empty( $attributes['title'] ) ) : ?>
							<<?php echo $attributes['titleTag']; ?>><?php echo $attributes['title']; ?></<?php echo $attributes['titleTag']; ?>>
						<?php endif; ?>
						<?php if( ! empty( $attributes['description'] ) ) : ?>
							<p><?php echo $attributes['description']; ?></p>
						<?php endif; ?>
						<?php if( ! empty( $attributes['buttonTitle'] ) ) : ?>
							<div class="card-item-btns">
								<a
									href="<?php echo ! empty( $attributes['buttonUrl'] ) ? esc_url( $attributes['buttonUrl'] ) : '#'; ?>"
									class="card-item-btn"
								>
									<?php echo esc_html( $attributes['buttonTitle'] ); ?>
								</a>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( ! empty( $attributes['imageId'] ) && $attributes['layout'] !== 'text-only' ) : ?>
					<div class="card-item-image">
						<?php
							echo wp_get_attachment_image(
								$attributes['imageId'],
								'full',
								false
							);
						?>
					</div>
				<?php endif; ?>
			</div>
		</li>
		<?php
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
}

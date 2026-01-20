<?php
namespace VKCustomBlocks\Blocks\Properties;

use VKCustomBlocks\Blocks\Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class PropertiesBlock extends Base {
	/**
	 * Block name
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public $name = 'vk-custom-blocks/properties';

	/**
	 * Block attributes
	 *
	 * @since 1.0.0
	 * @access protected
	 */
	protected $attributes = array(
		'align' => array(
			'type' => 'string',
		),
		'title' => array(
			'type' => 'string',
		),
		'sortDefaultText' => array(
			'type' => 'string',
		),
		'sortLowText' => array(
			'type' => 'string',
		),
		'sortHighText' => array(
			'type' => 'string',
		),
		'itemsFormat' => array(
			'type' => 'string',
		),
		'moreButtonText' => array(
			'type' => 'string',
		),
		'loadMoreText' => array(
			'type' => 'string',
		),
		'postsPerPage' => array(
			'type' => 'number',
			'default' => 3
		),
	);

	/**
	 * __construct
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {
		parent::__construct();
		add_action( 'wp_ajax_' . $this->name . '_sort', array( $this, 'sort_properties' ) );
		add_action( 'wp_ajax_nopriv_' . $this->name . '_sort', array( $this, 'sort_properties' ) );
		add_action( 'wp_ajax_' . $this->name . '_more', array( $this, 'more_properties' ) );
		add_action( 'wp_ajax_nopriv_' . $this->name . '_more', array( $this, 'more_properties' ) );
	}

	/**
	 * Get block title
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_title() {
		return __( 'Properties', 'vk-custom-blocks' );
	}

	/**
	 * Get block description
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_desc() {
		return __( 'A Gutenberg block for displaying a list of Properties', 'vk-custom-blocks' );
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
			'vk-properties-block-editor',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'Properties/Properties.js',
			array( 'wp-blocks', 'wp-i18n', 'wp-element', 'wp-editor', 'wp-components' ),
			VK_CUSTOM_BLOCKS_VERSION,
			true
		);

		// Register block editor script
		wp_register_script(
			'vk-properties-block-common',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'Properties/common.js',
			array( 'jquery' ),
			VK_CUSTOM_BLOCKS_VERSION,
			true
		);
		wp_enqueue_script( 'vk-properties-block-common' );
		wp_localize_script( 'vk-properties-block-common', 'VKCB_STORAGE', array(
			// AJAX parameters
			'ajax_action_sort' => $this->name . '_sort',
			'ajax_action_more' => $this->name . '_more',
			'ajax_url'	       => esc_url( admin_url( 'admin-ajax.php' ) ),
			'ajax_nonce'       => esc_attr( wp_create_nonce( admin_url( 'admin-ajax.php' ) ) ),
		) );

		// Register block frontend styles
		wp_register_style(
			'vk-properties-block-style',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'Properties/Properties.css',
			array(),
			VK_CUSTOM_BLOCKS_VERSION
		);

		// Register block editor styles
		wp_register_style(
			'vk-properties-block-editor-style',
			VK_CUSTOM_BLOCKS_URL . VK_CUSTOM_BLOCKS_DIR_BLOCKS . 'Properties/editor.css',
			array( 'wp-edit-blocks' ),
			VK_CUSTOM_BLOCKS_VERSION
		);

		// Register the block
		register_block_type( $this->name, array(
			'editor_script'   => 'vk-properties-block-editor',
			'editor_style'    => 'vk-properties-block-editor-style',
			'style'           => 'vk-properties-block-style',
			'attributes'      => $this->get_attributes(),
			'render_callback' => array( $this, 'render_callback' ),
		) );
	}

	/**
	 * sort_properties
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function sort_properties() {
		$nonce = sanitize_text_field( $_POST['nonce'] ?? '' );
		if ( ! wp_verify_nonce( $nonce, admin_url( 'admin-ajax.php' ) ) ) {
			wp_die( '', '', array( 'response' => 403, 'exit' => true ) );
		}

		$response = array(
			'success' => false,
			'error' => '',
			'items_text' => ''
		);
		$order = sanitize_text_field( $_POST['order'] ?? '' );
		$props = array(
			'attributes' => $_POST['attributes'] ?? array()
		);
		if ( ! empty( $order ) ) {
			$props = array_merge( $props, array(
				'meta_key' => 'property_price',
				'orderby'  => 'meta_value_num',
				'order' => $order
			) );
		}
		$response['properties'] = $this->get_properties( $props );

		if ( count( $response['properties'] ) > 0 ) {
			$response['success'] = true;
			$response['items_text'] = true;
		}

		echo wp_json_encode( $response );
		wp_die( '', '', array( 'exit' => true ) );
	}

	/**
	 * more_properties
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function more_properties() {
		$nonce = sanitize_text_field( $_POST['nonce'] ?? '' );
		if ( ! wp_verify_nonce( $nonce, admin_url( 'admin-ajax.php' ) ) ) {
			wp_die( '', '', array( 'response' => 403, 'exit' => true ) );
		}

		$response = array(
			'success' => false,
			'error' => '',
			'items_text' => ''
		);
		$order = sanitize_text_field( $_POST['order'] ?? '' );
		$props = array(
			'attributes' => $_POST['attributes'] ?? array(),
			'paged' => sanitize_text_field( $_POST['paged'] ?? 1 ),
		);
		if ( ! empty( $order ) ) {
			$props = array_merge( $props, array(
				'meta_key' => 'property_price',
				'orderby'  => 'meta_value_num',
				'order' => $order
			) );
		}
		$response['properties'] = $this->get_properties( $props );

		if ( count( $response['properties'] ) > 0 ) {
			$response['success'] = true;
			$response['items_text'] = true;
		}

		echo wp_json_encode( $response );
		wp_die( '', '', array( 'exit' => true ) );
	}

	/**
	 * Get properties
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function get_properties( $args = array() ) {
		$attributes = $args['attributes'] ?? array();
		unset( $args['attributes'] );

		$query = new \WP_Query( array_merge( array(
			'post_type' => 'properties',
			'posts_per_page' => ! empty( $attributes['postsPerPage'] ) ? $attributes['postsPerPage'] : 3,
			'post_status' => 'publish',
			'orderby'   => 'date',
			'order'     => 'DESC',
		), $args ) );
		$opt_currency = get_field( 'properties_currency', 'option' );
		$opt_area_units = get_field( 'properties_area_units', 'option' );
		$opt_rooms_units = get_field( 'properties_rooms_units', 'option' );
		$opt_floors_units = get_field( 'properties_floors_units', 'option' );
		ob_start();
		if ( ! empty( $query->posts ) ) :
			foreach ( $query->posts as $post_obj ) :
				$price = get_field( 'property_price', $post_obj );
				$address = get_field( 'property_address', $post_obj );
				$area = get_field( 'property_area', $post_obj );
				$rooms = get_field( 'property_rooms', $post_obj );
				$floor = get_field( 'property_floor', $post_obj );
				?>
				<li class="vkcb-properties-card-item">
					<div class="vkcb-properties-card-item-conteiner">
						<div class="vkcb-properties-card-item-image">
							<?php $attach_id = get_post_thumbnail_id( $post_obj->ID ); ?>
							<?php
								echo $attach_id ? wp_get_attachment_image(
									$attach_id,
									'full',
									false
								) : '';
							?>
						</div>
						<div class="vkcb-properties-card-item-content">
							<div class="vkcb-properties-card-item-head">
								<div class="vkcb-properties-card-item-head_left">
									<p class="vkcb-properties-card-item_price"><?php echo $opt_currency . number_format( $price, 0, '', ',' ); ?></p>
									<p class="vkcb-properties-card-item_address"><?php echo $address; ?></p>
									<ul class="vkcb-properties-card-item_props">
										<li class="vkcb-properties-card-item_prop-item vkcb-properties-card-item_area"><?php echo $area . ' ' . $opt_area_units; ?></li>
										<li class="vkcb-properties-card-item_prop-item vkcb-properties-card-item_rooms"><?php echo $rooms . ' ' . $opt_rooms_units; ?></li>
										<li class="vkcb-properties-card-item_prop-item vkcb-properties-card-item_floor"><?php echo $floor . ' ' . $opt_floors_units; ?></li>
									</ul>
								</div>
								<div class="vkcb-properties-card-item-head_right">
									<p class="vkcb-properties-card-item-for-area">
										<?php
											echo $opt_currency . sprintf(
												'%s for %s',
												( number_format( $price / $area, 0, '', ',' ) ),
												$opt_area_units
											);
										?>
									</p>
								</div>
							</div>
							<?php if ( ! empty( $post_obj->post_excerpt ) ) : ?>
								<p class="vkcb-properties-card-item_excerpt"><?php echo $post_obj->post_excerpt; ?></p>
							<?php endif; ?>
							<div class="vkcb-properties-card-item_btns">
								<a href="<?php echo get_the_permalink( $post_obj ); ?>" class="vkcb-properties-card-item_btn">
									<?php echo ( ! empty( $attributes['moreButtonText'] ) ? $attributes['moreButtonText'] : esc_html__( 'More', 'vk-custom-blocks' ) ); ?>
								</a>
							</div>
						</div>
					</div>
				</li>
				<?php
			endforeach;
		endif;
		$content = ob_get_contents();
		ob_end_clean();
		return array(
			'content' => $content,
			'found_posts' => $query->found_posts,
			'max_num_pages' => $query->max_num_pages
		);
	}

	/**
	 * Render callback
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function render_callback( $attributes, $content ) {
		$class = array(
			'vkcb-properties-filter-block',
		);
		if ( ! empty( $attributes['align'] ) ) {
			$class[] = 'align' . esc_attr( $attributes['align'] );
		}
		$properties = $this->get_properties( array( 'attributes' => $attributes ) );

		$itemsFormat = '';
		if ( ! empty( $attributes['itemsFormat'] ) ) {
			$itemsFormat = $attributes['itemsFormat'];
			if ( stripos( $attributes['itemsFormat'], '%s' ) === false ) {
				$itemsFormat .= ' %s';
			}
		}

		ob_start();
		?>
		<div class="<?php echo esc_attr(implode(' ', $class)); ?>">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2><?php echo $attributes['title']; ?></h2>
			<?php endif; ?>

			<div class="vkcb-properties-filter-container" data-attributes="<?php echo esc_attr( wp_json_encode( $attributes ) ); ?>">
				<div class="vkcb-properties-filter-loader"></div>
				<div class="vkcb-properties-filter-head">
					<?php if ( ! empty( $attributes['sortDefaultText'] ) ) : ?>
						<div class="vkcb-properties-filter-select-container">
							<select class="vkcb-properties-filter-select" name="sort">
								<option value=""><?php echo $attributes['sortDefaultText']; ?></option>
								<option value="DESC"><?php echo $attributes['sortLowText']; ?></option>
								<option value="ASC"><?php echo $attributes['sortHighText']; ?></option>
							</select>
							<div class="vkcb-properties-filter-select-arrow"></div>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $itemsFormat ) ) : ?>
						<div class="vkcb-properties-filter-items">
							<?php echo sprintf( $itemsFormat, $properties['found_posts'] ); ?>
						</div>
					<?php endif; ?>
				</div>
				<ul class="vkcb-properties-filter-body">
					<?php echo $properties['content']; ?>
				</ul>

				<?php if ( ! empty( $attributes['loadMoreText'] ) ) : ?>
					<div class="vkcb-properties-filter-load-more-container<?php echo ($properties['max_num_pages'] == 1 ? ' disactive' : ''); ?>">
						<a
							href="#"
							class="vkcb-properties-filter-load-more-btn"
							data-paged="1"
							data-limit="<?php echo $properties['max_num_pages']; ?>"
						><?php echo $attributes['loadMoreText']; ?></a>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
		$content = ob_get_contents();
		ob_end_clean();
		return $content;
	}
}

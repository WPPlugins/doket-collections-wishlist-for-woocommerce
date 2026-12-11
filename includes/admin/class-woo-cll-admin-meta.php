<?php 
/**
 * Admin Meta Panel HTML Class
 *
 * To handles some small panel HTML content for backend
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

class Woo_Cll_Admin_Meta { 

	public $model;

	function __construct() {

		global $woo_cll_model;

		$this->model = $woo_cll_model;
	}

	/**
	 * WooCommerce custom product tab
	 * 
	 * Adds a new tab to the Product Data postbox in the admin product interface
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_product_write_panel_tab() {
		 
		echo "<li class=\"woo_cll_collections_tab hide_if_grouped\"><a href=\"#woo_cll_collections\"><span>" . esc_html( woo_cll_get_label_plural() ) . "</span></a></li>";
	}
	
	/**
	 * WooCommerce custom product tab data
	 * 
	 * Adds the panel to the Product Data postbox in the product interface
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_product_write_panel() {

		global $post;

		$prefix = WOO_CLL_META_PREFIX;

		$icons	= array(
			'' 				=> esc_html__( 'Global Settings', 'doket-collections-wishlist-for-woocommerce' ),
			'none' 			=> esc_html__( 'None', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-star' 	=> esc_html__( 'Star', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-gift' 	=> esc_html__( 'Present', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-plus' 	=> esc_html__( 'Add', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-bookmark'=> esc_html__( 'Bookmark', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-heart' 	=> esc_html__( 'Heart', 'doket-collections-wishlist-for-woocommerce' )
		);

		// display the custom tab panel
		echo '<div id="woo_cll_collections" class="panel wc-metaboxes-wrapper woocommerce_options_panel tabs-content hide-all">';

			//Field for collection button disable
			woocommerce_wp_checkbox( array( 
										'id' 	=> $prefix .'hide_coll_btn',
										/* translators: %s: Collection label, singular */
										'label' => sprintf(esc_html__( 'Hide %s Button', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular()), 
										'cbvalue' 	=> 'disable',
										'desc_tip' 	=> true,
										/* translators: %s: Collection label, singular (lowercase) */
										'description' => sprintf(esc_html__( 'Check this box if you want to disable add to %s feature for this product.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true )),
										'value' => esc_attr( $post->_woo_cll_hide_coll_btn ) 
									) );

			//Field for add to collection button text
			woocommerce_wp_text_input( array(
				'id'          => $prefix .'add_to_collection_btn_text',
				'label'       => esc_html__( 'Button / Link Text', 'doket-collections-wishlist-for-woocommerce' ),
				/* translators: %s: Collection label, singular; in the next text, %s: Collection label, plural */
				'description' => '<br />'. sprintf( esc_html__( 'Here you can override the Add to %s button text for this product. Available template tag is :','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ) .' <code>{no_of_collections}</code> - '.sprintf( esc_html__( 'display the no of %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
				'data_type'   => 'text',
				'desc_tip'    => false,
			) );

			//Field for add to collection button type
			woocommerce_wp_select( array(
				'id'      => $prefix .'add_to_collection_btn_type',
				'label'   => esc_html__( 'Button / Link Type', 'doket-collections-wishlist-for-woocommerce' ),
				'options' => array(
					''			=> esc_html__( 'Global Settings', 'doket-collections-wishlist-for-woocommerce' ),
					'default'	=> esc_html__( 'Default', 'doket-collections-wishlist-for-woocommerce' ),
					'button' 	=> esc_html__( 'Button', 'doket-collections-wishlist-for-woocommerce' ),
					'link' 		=> esc_html__( 'Link', 'doket-collections-wishlist-for-woocommerce' )
				),
				/* translators: %s: Collection label, singular (lowercase) */
				'description' => sprintf( esc_html__('Here you can override add to %s button/link type for this product.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular(true) ),
				'desc_tip'    => true,
			) );

			//Field for add to collection button Icon
			woocommerce_wp_select( array(
				'id'      => $prefix .'add_to_collection_link_icon',
				'label'   => esc_html__( 'Icon', 'doket-collections-wishlist-for-woocommerce' ),
				'options' => $icons,
				/* translators: %s: Collection label, singular (lowercase) */
				'description' => '<br />'. sprintf( esc_html__( 'Override the icon to show next to the add to %s button/link for this product.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular(true) ),
				'desc_tip'    => true,
			) );

		echo '</div>';
	}
}
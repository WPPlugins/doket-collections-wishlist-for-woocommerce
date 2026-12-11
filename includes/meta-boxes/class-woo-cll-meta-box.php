<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Meta Box Class
 *
 * Handles MetaBox related functionality.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
class Woo_Cll_Meta_Box {
	
	public $model;
	
	public function __construct() {		
	
		global $woo_cll_model;
				
		$this->model = $woo_cll_model;
	}
	
	/*
	 * Add metabox on Collection post type
	 *
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	function woo_cll_add_meta_box() {
		
		$post_type = WOO_CLL_POST_TYPE_COLL;
		
		// add meta box for Product Details
		add_meta_box( 'woo_cll_products_meta', esc_html__( 'Products', 'doket-collections-wishlist-for-woocommerce'), array($this, 'woo_cll_products_meta_box_show'), $post_type, 'normal', 'high' );			

		// add meta box for Featured Collection
		/* translators: %s: Collection label, singular */
		add_meta_box( 'woo_cll_featured_coll_meta', sprintf( esc_html__( 'Featured %s', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ), array($this, 'woo_cll_featured_coll_meta_box_show'), $post_type, 'side', 'default' );
		
		do_action('woo_cll_add_replace_variation_feature');
	}

	
	/**
	 * Display Meta Box for Featured Collection
	 * 
	 * Handles to display meta box for Featured Collection
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_featured_coll_meta_box_show() {

		global $post;

		$prefix = WOO_CLL_META_PREFIX;
		
		$featured_checked	= get_post_meta( $post->ID, $prefix . 'featured_coll', true );
		
		echo '<table class="woocl-featured-wrapper form-table">
				<tbody>
					<tr valign="top">
						<th class="woocl-label-box">
							<label for="'.esc_attr( $prefix ).'featured_coll">'.esc_html__('Featured ?', 'doket-collections-wishlist-for-woocommerce').'</label>
						</th>
						<td>';
		wp_nonce_field( 'woo_cll_featured_coll_save', 'woo_cll_featured_coll_nonce' );
		/* translators: %1$s: Collection label, singular */
		echo '			<input type="checkbox" '.checked( $featured_checked, 'yes', false ).' id="'.esc_attr( $prefix ).'featured_coll" name="'.esc_attr( $prefix ).'featured_coll" value="yes"><br /><span class="description">'.esc_html( sprintf( __('Enable this %1$s as featured %1$s.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ) ).'</span>
						</td>
					</tr>
				 </tbody>
				</table>';
	}

	/**
	 * Save featured collection Meta
	 * 
	 * Handles to save featured collection meta
	 *
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_featured_coll_save_meta( $post_id ) {
		
		global $post_type;
		
		$prefix    = WOO_CLL_META_PREFIX;

		//verify the nonce before anything is read from the form
		if ( ! isset( $_POST['woo_cll_featured_coll_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woo_cll_featured_coll_nonce'] ) ), 'woo_cll_featured_coll_save' ) ) {
			return $post_id;
		}

		$post_type_object = get_post_type_object( WOO_CLL_POST_TYPE_COLL );

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )                // Check Autosave
		|| ( ! isset( $_POST['post_ID'] ) || $post_id != absint( $_POST['post_ID'] ) )        // Check Revision
		|| ( $post_type != WOO_CLL_POST_TYPE_COLL ) // Check if current post type is supported.
		|| ( ! current_user_can( $post_type_object->cap->edit_post, $post_id ) ) )       // Check permission
		{
		  return $post_id;
		}

		if( !isset( $_POST[ $prefix . 'featured_coll' ] ) ) {//check if featured collection checked
			
			// Update Custom Featured when not checked
			update_post_meta( $post_id, $prefix . 'featured_coll', '' );
		
		} else {
		
			// Update Custom Featured checked
			update_post_meta( $post_id, $prefix . 'featured_coll', 'yes' );
		}
	}
	
	/**
	 * Display Meta Box for Product details
	 * 
	 * Handles to display meta box for Product details
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_products_meta_box_show() {
		
		global $post;

		$prefix = WOO_CLL_META_PREFIX;
		
		$coll_id = $post->ID;
		
		echo wp_kses( (string) $this->model->woo_cll_get_admin_products_by_collection_id( $coll_id ), woo_cll_admin_products_allowed_html() );
		
	}
	
	/**
	 * Adding Hooks
	 *
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function add_hooks() {
		
		// add action for add metaboxes
		add_action( 'add_meta_boxes', array( $this, 'woo_cll_add_meta_box' ) );

		// add action to save custom meta
		add_action( 'save_post', array( $this, 'woo_cll_featured_coll_save_meta' ) );		
	}
}
<?php 

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Add Product to Edited collection
 *
 * This is the code for the pop up editor
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
?>

<div class="woo-cll-addpop-content woo-cll-collections-items-add-popup">

	<div class="woo-cll-header-popup woocl-clearfix">
		<div class="woo-cll-popup-header-title"><?php esc_html_e( 'Add a Product', 'doket-collections-wishlist-for-woocommerce' );?></div>
		<div class="woo-cll-popup-close"><a href="javascript:void(0);" class="woo-cll-addpop-close-btn"><img src="<?php echo esc_url( WOO_CLL_IMG_URL );?>/close_icon.png"></a></div>
	</div>
	<div class="woo-cll-popup-container ">

		<select class="woo_cll_add_product_id wc-product-search woo-cll-select-box" data-exclude="woo-cll-admin-pro-search" id="woo_cll_add_product_coll" data-placeholder="<?php esc_attr_e( 'Search for a product&hellip;', 'doket-collections-wishlist-for-woocommerce' ); ?>" data-action="woocommerce_json_search_products_and_variations" data-width="95%"></select>

		<div class="woo_cll_hide woo_cll_msg_info"></div>

		<div id="woo_cll_add_product_wrap">
			<input type="button" id="woo_cll_add_product_this_coll" class="button button-primary" value="<?php esc_html_e( 'Add', 'doket-collections-wishlist-for-woocommerce' );?>">
	 		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif';?>" class="woo_cll_hide woo_cll_loader_img">
	 		<span class="woo_cll_hide woocl_adding_msg"><?php esc_html_e('Adding...','doket-collections-wishlist-for-woocommerce');?></span>
		</div>
	</div>	
	
</div><!--.woo-cll-popup-content--> 
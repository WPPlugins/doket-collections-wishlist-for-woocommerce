<?php

/**
 * Template For Collection Listing
 * 
 * Handles to return design collection Listing
 * 
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/collection-listing/collection-listing.php
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.


if( !empty( $coll_items ) ) {
	
	foreach ( $coll_items as $key => $coll_item ) {
		
		 do_action( 'woo_cll_collection_product_listing_data', $coll_item, $coll_id, $collection_image, $product_count );
		 $product_count++;
	}
	if($product_count<=4 && $collection_image==true){
		for($i=$product_count; $i<=4; $i++ ){
	?>
		<div class="product_img_main pro-col-3"><img class="woocl-image-wrapper" src="<?php echo esc_url( WOO_CLL_IMG_URL )."/whitebox.jpg"?>" ></div>
	<?php }
	}
	
} else {

	$content = '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
	
	$content .= esc_html__( 'Nothing here yet, how about adding some products?', 'doket-collections-wishlist-for-woocommerce' );
	
	$content .= '</p></div>';
	
	echo wp_kses_post( $content );
	
}
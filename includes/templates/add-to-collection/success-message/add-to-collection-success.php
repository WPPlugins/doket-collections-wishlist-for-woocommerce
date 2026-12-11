<?php

/**
 * Template For Add To Collection Success popup
 * 
 * Handles to return design add to collection success popup
 * 
 * Override this template by copying it to 
 * yourtheme/woocommerce/woocommerce-collections/add-to-collection/success-message/add-to-collection-success.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>

<div class="woocl-wrapper">
	<div class="woocl-collection-top">
		<div class="coll-success"> </div>
		<div class="coll-textmsg">
			<span><?php esc_html_e( 'Added to', 'doket-collections-wishlist-for-woocommerce' );?></span>
			<span><?php
				if( empty( $cl_item_listsurl ) ) {?>
					<?php echo esc_html( $coll_title );?><?php
				} else {?>
					<a title="<?php echo esc_attr( $coll_title );?>" href="<?php echo esc_url($cl_item_listsurl);?>">
						<?php echo esc_html( $coll_title );?>
					</a><?php 
				} ?>
			</span>
		</div>
	</div>
	<div class="woocl-popup-img">
		<div class="woocl-image-display">
			<img src="<?php echo esc_url( $product_imgurl ); ?>" alt="image" />
		</div>
	</div>
	<div class="woocl-messagepart">
		<div class="woocl-msginfo">
			<p><?php echo esc_html( $product_title );?></P>
		</div>
		<div class="woocl-shopping">
			<button type="button" class="woocl-addbtn" id="collectItem"><?php 
				echo esc_html( apply_filters( 'woo_cll_add_to_collection_successs_msg', __('Continue Shopping','doket-collections-wishlist-for-woocommerce') ) );?>
			</button>
		</div>
	</div>
	<div class="clear"></div>	 
</div><!-- end of wrapper-->
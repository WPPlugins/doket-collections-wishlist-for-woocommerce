<?php

/**
 * Template For Collection Item Details
 * 
 * Handles to return design for collection item details popup
 * 
 * Override this template by copying it to yourtheme/woocommerce/woocommerce-collections/collection-edit/popups/item-details.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>

<div class="woocl-left-part">
	<div class="woocl-viewport"><img src="<?php echo esc_url( $product_imgurl );?>" alt="image" /></div>
</div><!-- end of left-part -->

<div class="woocl-right-part"><?php
	
	if( $is_trashed ) {?>
		<div class="woo-cll-notice"><?php echo esc_html__( 'Item Not Availble', 'doket-collections-wishlist-for-woocommerce' );?></div><?php
	}?>
	
	<div class="woocl-colwItem">
		<h2 class="woocl-summery">
			<?php if( $is_trashed ) {?>
				<?php echo esc_html( $coll_item_title );?>
			<?php } else { ?>
				<a class="woocl-summary-title regular" target="_blank" href="<?php echo esc_url($product_url);?>"><?php echo esc_html( $coll_item_title );?></a>
			<?php } ?>
		</h2><?php 
		if( !empty( $product_variation ) ) {
			echo '<div class="woocl-item-variation">' . wp_kses_post( $product_variation ) . '</div>';
		}?>
	</div>
	
	<div class="woocl-price">
		<span class="woocl-x-large"><span class="woocl-price-bin"><?php echo wp_kses_post( $product_price );?></span></span><?php 
		if( !empty( $saved_price ) ) {?>
			<div class="woocl-discount"><?php esc_html_e('You save','doket-collections-wishlist-for-woocommerce');?><span class="woocl-price-amount-saved"><?php echo ' ' . wp_kses_post( $saved_price );?></span> (<span class="woocl-price-savings-percent"><?php echo esc_html( $saved_per );?></span>%)</div><?php 
		} ?>
		<div class="woocl-instock"><?php echo wp_kses_post( apply_filters( 'woo_cll_coll_item_stock_popup_cntnt', $sale_stock ) );?></div>
		<div class="woocl-product-disc"><?php echo wp_kses_post( apply_filters( 'woo_cll_coll_item_desc_popup_cntnt', $product_desc ) );?></div>
	</div>

	<?php do_action( 'woo_cll_change_variation_product_data', $product, $coll_id, $coll_item_id, $product_id ); ?>
	
	<div class="woocl-summary-cart"><?php 
			
		if( $is_published ) { ?>
			<div class="woocl-add-btn-wrapper ">
				<a href="<?php echo esc_url( empty( $external_url ) ? $product_url : $external_url );?>" class="woocl-img-button" id="woocl-collectitem"><?php esc_html_e('More details','doket-collections-wishlist-for-woocommerce');?></a>
			</div>
			<?php if( $in_stock && $purchasable ) { ?>
			<div class="woocl-position woocl-add-cart-btn">
				<div class="woocl-add-cart-wrap woo_cll_star_icon">
					<a title="<?php esc_html_e('Add to Cart','doket-collections-wishlist-for-woocommerce');?>" id="woocl-add-to-cart" class="woocl-add-to-cart" href="javascript:void(0);"><?php esc_html_e('Add to Cart','doket-collections-wishlist-for-woocommerce');?></a>
					<i class="woo-cll-cart-success">&nbsp;</i>
					<div class="woo_cll_add_cart_loader">
						<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif' ?>" alt="loader"/>
						<span class="woo_cll_add_cart_msg"><?php esc_html_e(' Adding...','doket-collections-wishlist-for-woocommerce');?></span>
					</div>
					<a title="<?php esc_html_e('View Cart','doket-collections-wishlist-for-woocommerce');?>" target="_blank" class="woocl-view-cart" href="<?php echo esc_url($cart_page_url);?>"><?php esc_html_e('View Cart','doket-collections-wishlist-for-woocommerce');?></a>
					<div class="woocl-clear"></div>
				</div>
				<div class="woo_cll_add_cart_message"></div>
				<input type="hidden" class="woo-cll-product_id" value="<?php echo absint( $product_id );?>" />
				<input type="hidden" class="woo-cll-variarion_id" value="<?php echo absint( $variation_id );?>"/>
				<input type="hidden" class="woo-cll-variarion_data" value="<?php echo esc_attr( wp_json_encode( $selected_variation ) );?>"/>
			</div>
		<?php }
		}?>
		
		<table class="woocl-product-details">
			<tbody>
				<tr>
					<th class="th-width"><?php esc_html_e('SKU','doket-collections-wishlist-for-woocommerce')?></th>
					<td><?php echo ': ' . esc_html( $product_sku );?></td>
				</tr><?php 
				if( !empty( $product_weight ) ) {?>
					
					<tr>
						<th class="th-width"><?php esc_html_e('Weight','doket-collections-wishlist-for-woocommerce')?></th>
						<td><?php echo ': ' . esc_html( $product_weight );?></td>
					</tr><?php 
					
				} if( !empty( $product_dimention ) ) { ?>
					
					<tr>
						<th class="th-width"><?php esc_html_e('Dimensions','doket-collections-wishlist-for-woocommerce')?></th>
						<td><?php echo ': ' . esc_html( $product_dimention );?></td>
					</tr><?php 
					
				} if( !empty( $product_categories ) ) {?>
					
					<tr>
						<th class="th-width"><?php esc_html_e(' Category','doket-collections-wishlist-for-woocommerce')?></th>
						<td><?php echo ': ' . wp_kses_post( $product_categories );?></td>
					</tr><?php 
					
				} if( !empty( $product_tags ) ) {?>
					
					<tr>
						<th class="th-width"><?php esc_html_e('Tags','doket-collections-wishlist-for-woocommerce')?></th>
						<td><?php echo ': ' . wp_kses_post( $product_tags );?></td>
					</tr><?php 
					
				} ?>
			</tbody>
		</table>
	</div>
</div><!-- end of right-part-->
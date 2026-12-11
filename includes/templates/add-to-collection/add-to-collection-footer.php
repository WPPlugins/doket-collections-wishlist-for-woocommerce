<?php

/**
 * Template For Add To Collection Footer
 * 
 * Handles to return design add to collection Footer popup
 * 
 * Override this template by copying it to 
 * yourtheme/woocommerce/woocommerce-collections/add-to-collection/add-to-collection-footer.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>
	<div class="woocl-footer">
		<div class="woocl-myicon">
			<i class="woocl-icon"></i>
		</div>
		<div class="woocl-notes"><?php
			/* translators: %s: Collection label, plural */
			echo esc_html( sprintf( __( 'Your %s will be public on your profile.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) ); ?>
		</div>
		<div class="woocl-acts">
			<a class="woocl-close"><?php esc_html_e('Cancel', 'doket-collections-wishlist-for-woocommerce');?></a>
			<button type="button" class="clnwbtn woocl-btn btn-prim" id="woo-cll-addtocoll"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Add to %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) ); ?></button>
			<img id="woo_cll_add_coll_loader" src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif' ?>"/>
			<span class="woocl_adding_msg">
			<?php esc_html_e(' Adding...','doket-collections-wishlist-for-woocommerce');?>
			</span>
		</div>
	</div><!-- end of footer-->
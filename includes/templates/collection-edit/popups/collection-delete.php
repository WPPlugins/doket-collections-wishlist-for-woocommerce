<?php

/**
 * Template For Collection Delete
 * 
 * Handles to return design for delete a collection popup
 * 
 * Override this template by copying it to yourtheme/woocommerce/woocommerce-collections/collection-edit/popups/collection-delete.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>

<!-- Collection Delete Popup -->

<div class="woocl-modal-delete-inwrapper">
  <div class="woocl-modal-nextwrapper">
	<div class="woocl-delete-middlepart">
		<div class="woocl-wrapper">
		<div class="woocl-border">
				<div class="woocl-toper"><div class="woocl-closer"></div>
				</div><!-- end of top -->
		</div><!-- end of wrapper -->
		<div class="woocl-innerblock">
			<div class="woocl-wrapper">
				<div class="woocl-message">
					<div class="woocl-warning">
					<div class="woocl-pub"><p><?php esc_html_e('Are you sure want to','doket-collections-wishlist-for-woocommerce');?></p><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'delete this %s?', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>
					</div><!-- end of warning -->
					<div class="woocl-subtext"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( '(This will be permanent and you will not be able to view this %s again.)', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></div>
				</div><!-- end of message -->
				<div class="woocl-clear"></div>
				 <div class="woocl-click">
				 	<div class="woocl-buttons">
				 		<div class="woocl-cancel"><button type="button" class="woocl-btn" id="collectitem"><?php esc_html_e('Cancel','doket-collections-wishlist-for-woocommerce');?></button></div>
				 		<div class="woocl-confirm">
				 			<button type="button" class="woocl-btn" id="woocl-coll-delete"><?php esc_html_e('Yes, Delete','doket-collections-wishlist-for-woocommerce');?></button>
				 			<div class="woo_cll_loader">
						 		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif';?>" class="woo_cll_loader_img">
						 		<span class="woo_cll_updating_msg"><?php esc_html_e('Deleting...','doket-collections-wishlist-for-woocommerce');?></span>
				 			</div>
				 			<input type="hidden" class="woocl-coll_id" value="<?php echo esc_attr( $coll_id );?>"/>
				 		</div>
				 	</div><!-- end of button -->
				 </div><!-- end of click -->
			 </div><!-- end of wrapper-->
		 </div><!-- end of inner-->
			 <div class="woocl-clear"></div>
		</div> <!-- end of border -->
	</div>	<!-- end of middlepart-->
	</div><!-- end of modal-wrapper1 -->
	<div class="woocl-overlay"></div>
</div>	<!-- end of modal-inwrapper -->
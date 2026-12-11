<?php

/**
 * Template For Share via Email
 * 
 * Handles to return design for Email Share
 * 
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/social-buttons/popup/email-share.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>

<div class="woocl-modal-share-wrapper">  
 <div class="woocl-share-middle">
	<div class="woocl-top"><div class="woocl-close woocl-close-style"></div></div>
        <div class="woocl-share-inner">
			<div class="woocl-share-header">
				<div class="woocl-title"><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Share This %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>
			</div><!-- end of share-header -->
	        <div class="woocl-inseporator"></div>

	       <div class="woocl-share-inputarea">
	       		<input type="hidden" id="woocl-coll-id" value="<?php echo esc_attr( $coll_id );?>" />
				<div class="woocl-yourname"><p><label for="woocl-your-name"><?php esc_html_e('Your Name','doket-collections-wishlist-for-woocommerce');?></label></p>
					<input type="text" id="woocl-your-name" class="woocl-your-name" />
					<div class="woocl-sendername-msg woo_cll_errors woo_cll_msgs"><p class="woo_cll_message"><?php esc_html_e('Please enter your name','doket-collections-wishlist-for-woocommerce');?></p></div>
				</div>
				<div class="woocl-youremailadd"><p><label for="woocl-your-emailadd"><?php esc_html_e('Your Email Address','doket-collections-wishlist-for-woocommerce');?></label></p>
					<input type="text" id="woocl-your-emailadd" class="woocl-your-emailadd" />
					<div class="woocl-senderemail-msg woo_cll_errors woo_cll_msgs"><p class="woo_cll_message"><?php esc_html_e('Please enter your email address','doket-collections-wishlist-for-woocommerce');?></p></div>
				</div>										
				
				<div class="woocl-friendemailadd"><p><label for="woocl-friend-emailadd"><?php esc_html_e("Friend's Email Address",'doket-collections-wishlist-for-woocommerce');?></label></p>
					<div class="woocl-notification"><p><?php /* translators: %d: Maximum number of email addresses */ echo esc_html( sprintf( __( 'To send to multiple email addresses (up to %d), separate each email with a comma', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_share_email_max_recipients() ) );?></p></div>
					<input type="text" id="woocl-friend-emailadd" class="woocl-friend-emailadd" />
					<div class="woocl-friendemail-msg woo_cll_errors woo_cll_msgs"><p class="woo_cll_message"><?php esc_html_e('Please enter one or more email addresses','doket-collections-wishlist-for-woocommerce');?></p></div>
				</div>										

				<div class="woocl-yourmessage"><p><label for="woocl-your-message"><?php esc_html_e('Your Message','doket-collections-wishlist-for-woocommerce');?></label></p>
					<div class="woocl-notification"><p><?php esc_html_e('optional','doket-collections-wishlist-for-woocommerce');?></p></div>
				 	<textarea rows="3" id="woocl-your-message"></textarea>	
				</div>										
				
			</div><!-- end of share-inputarea -->
				
			<div class="woocl-share-footer">
				<div class="woocl-share-acts">
					<button type="button" id="woocl-email-share-btn" class="woocl-share-btn"><?php esc_html_e('Send Now','doket-collections-wishlist-for-woocommerce');?></button>
					<div class="woo_cll_email_share_loader"><img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif' ?>" alt="loader"/><span class="woo_cll_email_share_msg"><?php esc_html_e(' Sending...','doket-collections-wishlist-for-woocommerce');?></span></div>
				</div>
            </div><!-- end of footer-->	
			
		</div>	<!-- end of inner-->	
	</div>	<!-- end of mid-->
	 <div class="woocl-overlay"></div>
 	</div>
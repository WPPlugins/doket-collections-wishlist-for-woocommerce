<?php

/**
 * Template For Collection Item List
 * 
 * Handles to return design collection item listing
 * 
 * Override this template by copying it to 
 * yourtheme/woocommerce/woocommerce-collections/collection-item-listing/collection-item-listing-content.php
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly 
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.

// Get current_user
$cl_current_user 		= wp_get_current_user();

// Get Disable role options

?>

<div class="woocl-item-block col-<?php echo esc_attr( $class_value );  ?>">

	<a class="woocl-image-wrapper">
		<span class="woocl-imgwrp woocl-thumb">
			<div class="woocl-click-image image_height">
				<img class="woocl-coll_img" src="<?php echo esc_url( $product_imgurl );?>" alt="image"  title="<?php echo esc_attr( $coll_title );?>" />
			</div>
		</span>
	</a>
	
	<?php do_action( 'woo_cll_after_collection_item_image', $coll_id ); ?>
	
	<div class="woocl-arr"></div>
	<div class="woocl-note">
		<?php echo wp_kses_post( $coll_disc );?>
		
		<?php do_action( 'woo_cll_after_collection_item_description', $coll_id ); ?>
	</div>

	<div class="woocl-item-details">
		<div class="woocl-item-detailsFull">
			<div class="woocl-item-title">
			   <a class="woocl-lens-item" href="<?php echo esc_url($product_url);?>"><?php echo esc_html( $coll_title );?></a>		   
			   
			   <?php //do_action( 'woo_cll_after_collection_item_title', $coll_id ); ?>
			</div> <!--- end woocl-itemtitle -->
			
			<?php if( !empty( $product_variation ) ) {
				echo '<div class="woocl-item-variation">' . wp_kses_post( $product_variation ) . '</div>';
			}?>
			
			<div class="woocl-item-price">
				<?php echo wp_kses_post( $product_price );?>
				
				<?php do_action( 'woo_cll_after_collection_item_price', $coll_id ); ?>
			</div>
		</div> <!--- end woocl-item-detailsFull-->
		
		<?php do_action( 'woo_cll_after_collection_item_details', $coll_id , $product_id ); ?>
		
	</div>     <!--- end woocl-item-details-->
	
	<div class="woocl-iconbtn <?php echo esc_attr( $add_collbtn_class );?>">
		
		<?php if( !is_user_logged_in() && get_option( 'woo_cll_guest_options' ) != 'yes' ) { echo '<a href="'. esc_url( woo_cll_redirect_link_for_non_login_user() ).'">'; }?>
			<div class="woocl-iconsmall"></div>
		<?php if( !is_user_logged_in() && get_option( 'woo_cll_guest_options' ) != 'yes' ) { echo '</a>'; }?>

		<div class="woocl-colw-tooltip"><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Save, organize and share what you love by adding this to a %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>

	</div>

	<input type="hidden" class="woocl-coll-item-id" value="<?php echo esc_attr( $coll_item['ID'] );?>"/>
	<input type="hidden" class="woo-cll-product_id" value="<?php echo esc_attr( $product_id ); ?>" />

</div><!--- end woocl-cv-wrp woocl-cv-res-->
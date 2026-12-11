<?php
/**
 * Template For Collection Edit
 * 
 * Handles to return design collection edit
 * 
 * Override this template by copying it to yourtheme/woocommerce/woocommerce-collections/collection-edit/collection-edit-content.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.

global $woo_cll_model;

// Get current_user
$cl_current_user 		= wp_get_current_user();

// Get Disable role options

?>
	
<div class="woocl-item-block col-<?php echo esc_attr( $class_value ); ?>">
	<a class="woocl-image-wrapper">
		<span class="woocl-vishide"><?php echo esc_html( wp_unslash( $coll_item['post_title'] ) );?></span>
		<span class="woocl-imgwrp woocl-thumb">
			<div class="woocl-click-image">
				<img class="woocl-coll_img" src="<?php echo esc_url( $product_imgurl );?>" alt="image"  title="<?php echo esc_attr( wp_unslash( $coll_item['post_title'] ) );?>" />
			</div>
			<i></i>
		</span>
	</a>
	<div class="woocl-arr"></div>
		<div class="woocl-note">
			<input type="text" placeholder="<?php esc_html_e('Say something about this item','doket-collections-wishlist-for-woocommerce');?>" name="woocl_coll_item_disc[<?php echo absint( $coll_item['ID'] );?>][desc]" class="woocl-entertesttext woocl_coll_item_disc[<?php echo absint( $coll_item['ID'] );?>][desc]" value="<?php echo esc_attr( wp_unslash( $coll_item['post_content'] ) );?>" >
	    </div>  
		<div class="woocl-item-details">
			<div class="woocl-item-details-full">
				<div class="woocl-item-title">
				   <a class="woocl-lens-item" href="<?php echo esc_url($product_url);?>"><?php echo esc_html( wp_unslash( $coll_item['post_title'] ) );?></a>
				</div> <!--- end woocl-itemtitle -->
				<?php if( !empty( $product_variation ) ) {
					echo '<div class="woocl-item-variation">' . wp_kses_post( $product_variation ) . '</div>';
				}?>
				<div class="woocl-itemprice"><?php echo wp_kses_post( $product_price );?></div>
					
			</div> <!--- end woocl-itemDetailsFull-->
		</div>     <!--- end woocl-itemdetails-->
		<div class="woocl-iconbtn <?php echo esc_attr( $add_collbtn_class );?>">
			<div class="woocl-iconsmall"></div>
			<div class="woocl-iconsmall2"></div>
			<div class="woocl-colw-tooltip"><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Save, organize and share what you love by adding this to a %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>
		</div>
		<div class="woocl-delete-button">
			<div class="woocl-deleteicon"></div><!-- CANCEL BUTTON HOVER EFFECT -->
		</div>
		<div class="woocl-delete-success">
			<div class="woocl-imgtxt"><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'This item has been removed from your %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>
		</div>
		<div class="woocl-hoverbox">
			<div class="woocl-imgtxt"><p><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Want to remove this item from your %s?', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></p></div>
			<div class="woocl-hoverbtn">
			  	<div class="woocl-cancelbtn"><button type="button" class="woocl-hover-click-btn" ><?php esc_html_e('Cancel','doket-collections-wishlist-for-woocommerce');?></button></div>
				<div class="woocl-removebtn"><button type="button" class="woocl-hover-click-btn woocl-remove-coll-item"><?php esc_html_e('Remove','doket-collections-wishlist-for-woocommerce');?></button></div>
			</div>  <!--- end hoverbtn-->
		</div><!--- end hoverbox-->
		<?php if( $coll_item_total > 1 ) {?>
		<div class="woocl-coverimage">
			<a class="woocl-cover-image"><?php esc_html_e('Make cover image','doket-collections-wishlist-for-woocommerce');?></a>
		</div>
		<?php }?>
		<input type="hidden" class="woocl-product-imgurl" value="<?php echo esc_url( $product_imgurl );?>"/>
		<input type="hidden" class="woocl-coll-item-id" value="<?php echo absint( $coll_item['ID'] );?>"/>
		<input type="hidden" class="woo-cll-product_id" value="<?php echo absint( $product_id );?>"/>
		
</div><!-- end woocl-item-block-->
<?php
/**
 * Add To Collection Button Template
 * 
 * Override this template by copying it to yourtheme/woocommerce/woocommerce-collections/collection-button/collection-button.php
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.

// Get current_user
$cl_current_user 		= wp_get_current_user();

//Get Guest option
$cl_guest_options 		= get_option( 'woo_cll_guest_options' );

// Get Disable role options
$icon_position = !empty( $icon_position ) ? $icon_position : 'left';

//The settings preview renders this button without a product
$product_id = !empty( $product_id ) ? $product_id : '';

if ( !is_user_logged_in() && $cl_guest_options != 'yes' ) {//If user is not login
?>
	
	<div class="woocl-click woocl-clearfix <?php echo esc_attr( $variation_class );?>">
			<a class="<?php echo esc_attr( $button_class );?>" href="<?php echo esc_url( woo_cll_redirect_link_for_non_login_user() ); ?>" title="<?php echo esc_attr( $add_to_coll_btn );?>">
			<?php if( $icon_position == 'left' ) { ?>
				<i class="<?php echo esc_attr( $add_to_coll_btnicon );?> woocl-left"></i>
			<?php } ?>
			<span class="woocl-btn-label"><?php echo esc_html( $add_to_coll_btn );?></span>
			<?php if( $icon_position == 'right' ) { ?>
				<i class="<?php echo esc_attr( $add_to_coll_btnicon );?> woocl-right"></i>
			<?php } ?>
		</a>
	</div><?php 
	
} else { ?>

		<div class="woocl-click woocl-clearfix <?php echo esc_attr( $variation_class );?>">
			<a href="javascript:void(0);" class="show_dropbox <?php echo esc_attr( $button_class );?>" title="<?php echo esc_attr( $add_to_coll_btn );?>">
				<?php if( $icon_position == 'left' ) { ?>
					<i class="<?php echo esc_attr( $add_to_coll_btnicon );?> woocl-left"></i>
				<?php } ?>
				<span class="woocl-btn-label"><?php echo esc_html( $add_to_coll_btn );?></span>
				<?php if( $icon_position == 'right' ) { ?>
					<i class="<?php echo esc_attr( $add_to_coll_btnicon );?> woocl-right"></i>
				<?php } ?>
			</a>
			<input type="hidden" class="woo-cll-product_id" value="<?php echo esc_attr( $product_id );?>" />
			<input type="hidden" class="woo-cll-variable_id" value="" />
		</div><?php
}
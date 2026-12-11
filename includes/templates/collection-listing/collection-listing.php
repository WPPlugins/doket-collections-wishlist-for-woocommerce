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

//Check if follow collection author enabled
if( !empty( $coll_follow_args ) ) {
	do_action( 'wpw_fp_follow_author', $coll_follow_args ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- hook of the separate "Follow My Blog Post" plugin, fired only when its integration is enabled.
}

//if collection available
if( !empty( $collections ) ) {
	
	if( !empty( $single_user ) ) { //if user name pass by url
		
		$created_by_text = sprintf( '%s %s <a href="%s">%s</a>', woo_cll_get_label_plural(), esc_html__('by','doket-collections-wishlist-for-woocommerce'), esc_url($author_coll_url), esc_html( $single_user ) );

		echo '<div class="woocl-created-author">'.wp_kses_post( $created_by_text ).'</div>';
	}?>

	<div class="woocl-coll-size woocl-clearfix">
		<div class="woocl-pull-left"><?php
			
			if( is_account_page() ) {?>
				<a href="<?php echo esc_url($my_coll_url);?>"><?php 
					/* translators: %s: Collection label, plural */
					echo esc_html( sprintf( __( 'My %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );
				?></a>
				( <a href="<?php echo esc_url($my_coll_url);?>"><span class="count"><?php echo esc_html( $coll_total );?></span></a> )<?php
				
			} else if( $collection_title == 'default' ) {
				
				?><span class="count"><?php echo esc_html( $coll_total );?></span><?php echo ' ' . esc_html( woo_cll_get_label_plural() );
			} else if ( !empty($collection_title) ) { ?>

				<a href="<?php echo esc_url($my_coll_url);?>"><?php echo esc_html( $collection_title ); ?></a>
					
				<?php // Show count
				if( $show_count == 'true' ) { ?>
					( <a href="<?php echo esc_url($my_coll_url);?>"><span class="count"><?php echo esc_html( $coll_total );?></span></a> )<?php
				}
			} ?>
		</div><?php 
		if( is_account_page() || $enable_see_all == "true" ) { ?>
			<div class="woocl-pull-right">
				<a href="<?php echo esc_url($all_coll_url);?>" title="<?php /* translators: %s: Collection label, plural */ echo esc_attr( sprintf( __( 'See All %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?>"><?php echo esc_html( sprintf( __( 'See All %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></a>
			</div><?php 
		}?>
	</div>
<?php
}?>

<div class="woocl-collections-gallery">
	<?php if( $cl_enable_sorting == 'yes' && $allow_search_sort ) {?>
	<div class="woocl-search-bar-wrap">
		<form method="GET" action="">
		  	<?php
		  	if( $cl_enable_sorting == 'yes' ){
		  	?>
		  	<select id="woocl-coll-sorting" name="woo_cll_sort">
		  		<option value=""><?php esc_html_e( 'Default Sorting', 'doket-collections-wishlist-for-woocommerce' );?></option>
		  		<?php
		  		if( !empty( $sort_optns ) ) {
		  			
		  			foreach ( $sort_optns as $key => $value ) {
		  				echo "<option value='" . esc_attr( $key ) . "' ".selected( $key, $cl_sorting, false)." > " . esc_html( $value ) . " </option>";
		  			}
		  		}?>
		  	</select>
		  <?php } ?>
	  	</form>
   </div>
   <?php }
   	//Collection listing hook
	do_action( 'woo_cll_collection_listing_loop', $collections, $user_id );?>
</div>

<input class="woocl-total-pages" type="hidden" value="<?php echo esc_attr( $total_coll_pages );?>" />
<input class="woocl-curr-page" type="hidden" value="1" /><?php 

if( !$fixed_coll && $total_coll_pages > 1 ) {
	
	//get scroll option
	$cl_scroll_options	= get_option( 'woo_cll_scroll_options' );

	if( $cl_scroll_options == 'yes' ) {
		if( !empty( $collections )) {
		?>
		<div class="woocl_load_more_wrap coll-button-wrp woocl-clearfix">
			<button class="woocl_load_more woocl-btn btn-s woocl-btn-ter" data-pagi = "2" data-author="<?php echo esc_attr( $data_author );?>"><?php esc_html_e('Load More','doket-collections-wishlist-for-woocommerce');?></button>
			<div class="woo_cll_loader">
		 		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif';?>" class="woo_cll_loader_img">
		 		<span class="woo_cll_load_msg"><?php esc_html_e(' Loading...','doket-collections-wishlist-for-woocommerce');?></span>
 			</div>
		</div>
	<?php 
		}
	} else {?>
		<span data-pagi = "2" data-author="<?php echo esc_attr( $data_author );?>" id="woo-collection-loop-loader"><img class="woo_clldisplay_none" src="<?php echo esc_url( WOO_CLL_URL ); ?>/includes/images/woo-cll-loader-big.gif" /></span><?php 
	}
}
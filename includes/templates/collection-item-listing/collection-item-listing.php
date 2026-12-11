<?php

/**
 * Template For Collection Item Listing
 * 
 * Handles to return design collection item listing
 * 
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/collection-item-listing/collection-item-listing.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.
?>

  <div class="woocl-collection woocl-clearfix">
	  <div class="woocl-collection-info">
	     	<div class="woocl-titlename">
	     		<h2>
	     			<?php
	     			echo esc_html( $coll_title );

	     			//Display if total price enabled
			     	if( !empty( $collection_subtitle_text ) ) {
			     		echo '<div class="woocl-coll-total-price">' . wp_kses_post( $collection_subtitle_text ) . '</span>';
			     	}?>
	     		</h2>
	     		<input type="hidden" value="<?php echo absint( $coll_id ); ?>" class="woo-cll-collection-id">
	     		<?php 
	     		
	     		//Action after collection title
	     		do_action( 'woo_cll_collection_title_after', $coll_id, $coll_items );

	     		if ( $curr_user_ID != $coll_author ) { ?>
					<div class="woocl-widget woocl-item-list-followbtn"><?php 

						//check follow my blog post is activated or not
						if( woo_cll_is_follow_activate() ) {
							echo do_shortcode( '[wpw_follow_me id="'.$coll_id.'" disablecount="true"][/wpw_follow_me]' );
						}?>
					</div><?php 
	     		} ?>
	     	</div>

		    <div class="woocl-acts">
		     	<?php
		     	if( $owner && woo_cll_user_can_update_collection($coll_id) ) { ?>
		     		<span class="woocl-acts-item">
			     		<button type="button" data-woocl-href="<?php echo esc_url($cl_edit_pageurl);?>" class="clnwbtn woocl-btn btn-prim" id="collectItem"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Edit %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></button>
			     	</span>
		     	<?php }?>
	     	</div>
	     	<div class="woocl-clear"></div>

	     	<?php
			if( !empty( $user_name ) ) { //if user name pass by url

				$created_by_text = sprintf( '%s <a href="%s">%s</a>', esc_html__('Created by','doket-collections-wishlist-for-woocommerce'), esc_url($author_coll_url), esc_html( $user_name ) );
				?>

				<div class="woocl-titlename woocl-created-text">
					<a href="<?php echo esc_url($author_coll_url);?>">
						<div class="woocl-user-photo">
							<?php echo wp_kses_post( $author_avatar );?>
						</div>
					</a>
					<div class="woocl-user-curatedby">
						<div class="woocl-user-name"><?php echo wp_kses_post( $created_by_text );?></div>
						<div class="woocl-lastupdated">
							<span class="woocl-lastupdatedLabel"><?php esc_html_e('Last updated: ','doket-collections-wishlist-for-woocommerce');?></span><span class="woocl-collectionupdated"><?php echo esc_html( $coll_modified_date );?></span>
						</div>
					</div>
				</div><?php 
			}?>
	     	<div class="woocl-innerline">
	     		<p>
	     			<?php echo wp_kses_post( nl2br( $coll_content ) );?>
	     		</p>
	     	</div><!-- end .woocl-innerline -->
	   </div><!--- end woocl-collection-info -->
	  <div class="woocl-clear"></div>


	<?php 
	if( !empty( $coll_items ) ) {//check if collection items not empty
		
		if( !( $coll_status == 'private' ) || $owner ) {//check if not private or owner
			
			// get all social share buttons 
			do_action( 'woo_cll_collection_share_buttons' ); 
		}

	?>

	<div class="woocl-clear"></div>
	<div class="woocl-items">
  		<div class="woocl-collect-item woocl-clearfix">
  		   <span><?php echo esc_html( $coll_item_total );?></span><p><?php esc_html_e('items','doket-collections-wishlist-for-woocommerce');?></p>
  		</div>
	<?php 
		//check follow my blog post is activated or not
		if( woo_cll_is_follow_activate() ) {
			
	  		echo '<div class="header-separator">|</div><div class="woocl-follower">';
					
			$follow_text = sprintf( '<span>%s</span><p>%s</p>', esc_html( $follow_count ), esc_html__( ' followers','doket-collections-wishlist-for-woocommerce' ) );
			echo wp_kses_post( $follow_text );
			
	  		echo '</div>';
		} ?>
	  		 
	  </div><!--- end woocl-items -->
	  	
	  <div class="woocl-update">	
	  	<div class="woocl-lastUpdated">
	  		<span class="woocl-lastUpdatedLabel"><?php esc_html_e('Last updated: ','doket-collections-wishlist-for-woocommerce');?></span>
	  		<span class="woocl-collectionUpdated"><?php echo esc_html( $coll_modified_date );?></span>
	  	</div>
	  </div>	<!--- end woocl-update -->
	  <?php }?>
	  <div class="woocl-row-item woocl-clear">
	  	<?php if( $cl_enable_sorting == 'yes' ){?>
		<div class="woocl-search-bar-wrap">
			<form method="GET" action="">
			  	<?php
			  	if( $cl_enable_sorting == 'yes' ) {?>
			  	<select id="woocl-coll-sorting" name="woo_cll_sort">
			  		<option value=""><?php esc_html_e( 'Default Sorting', 'doket-collections-wishlist-for-woocommerce' );?></option>
			  		<?php
			  		if( !empty( $sort_optns ) ) {
						foreach ( $sort_optns as $key => $value ) {
			  				echo "<option value='" . esc_attr( $key ) . "' ".selected( $key, $cl_sorting, false )." > " . esc_html( $value ) . " </option>";
			  			}
			  		}?>
			  	</select>
			  <?php }?>
		  	</form>
		</div>
	   <?php }?>
	  </div>
	  <div class="woocl-collections">
		<?php do_action( 'woo_cll_collection_item_listing_loop', $coll_items, $coll_id, false ); ?>
	  </div> 	<!--- end woocl-collections -->
	</div>	<!--- end woocl-collection -->
	
	<input type="hidden" id="woocl-coll-id" value="<?php echo absint( $coll_id );?>" />
	<input class="woocl-item-total-pages" type="hidden" value="<?php echo esc_attr( $total_coll_item_pages );?>" />
	<input class="woocl-item-curr-page" type="hidden" value="1" /><?php 

if( $total_coll_item_pages > 1 ) {

	if( $cl_scroll_options == 'yes' ) {?>
		<div class="woocl_load_more_wrap coll-button-wrp woocl-clearfix">
			<button class="woocl_load_more_item woocl-btn btn-s woocl-btn-ter" data-pagi = "2"  data-is_ajax = "1"><?php esc_html_e('Load More','doket-collections-wishlist-for-woocommerce');?></button>
			<div class="woo_cll_loader">
		 		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif';?>" class="woo_cll_loader_img">
		 		<span class="woo_cll_load_msg"><?php esc_html_e(' Loading...','doket-collections-wishlist-for-woocommerce');?></span>
 			</div>
		</div>
	<?php 
	} else { ?>
		<div data-pagi = "2"  data-is_ajax = "1" id="woo-collection-item-loop-loader"><img class="woo_clldisplay_none" src="<?php echo esc_url( WOO_CLL_URL ); ?>/includes/images/woo-cll-loader-big.gif" /></div><?php 
	}
}
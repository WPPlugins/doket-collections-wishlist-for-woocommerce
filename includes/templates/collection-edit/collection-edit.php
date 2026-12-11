<?php
/**
 * Template For Collection Edit
 * 
 * Handles to return design collection edit
 * 
 * Override this template by copying it to yourtheme/woocommerce/woocommerce-collections/collection-edit/collection-edit.php
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.
?>

<div class="woocl-collection">
	<form method="POST" class="woocl-edit-form" action="">
	  <div class="woocl-collection-info">
	     	<div class="woocl-titlename">
	     		<h1 title="<?php /* translators: %1$s: Collection label, singular */ echo esc_attr( sprintf( __( 'Explore %1$s: My %1$s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) ); ?>" class="woocl-collectiontitle"><input type="text" name="woocl_coll_title" value="<?php echo esc_attr( $coll_title ); ?>" class="woocl-edittitle"></h1>
	     	</div>
	     	<div class="woocl-acts">
	     		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif' ?>" id="woo_cll_update_loader" alt="image"><span class="woo_cll_update_msg"><?php esc_html_e(' Updating...','doket-collections-wishlist-for-woocommerce');?></span>
	     		<button type="button" id="woocl-update-collection" class="woocl-click-button"><?php esc_html_e('Done editing','doket-collections-wishlist-for-woocommerce');?></button>
	     		<input type="hidden" name="woocl_collection_id" class="woocl-collection-id" value="<?php echo esc_attr( $coll_id );?>"/>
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
			</div>
			<?php }?>	     	
	     	<div class="woocl-innerline">
	     		<div class="woocl-entertext">
	     			<?php 
	     			if( $enable_editor_coll_desc == 'yes' ) {

						$settings = array( 'media_buttons' => false , 'tinymce' => true, 'textarea_rows' => 2 );
	     				wp_editor( $coll_content, 'woocl_coll_desc', $settings );
	     			} else {?>
	     			<textarea name="woocl_coll_desc" placeholder="<?php /* translators: %s: Collection label, singular */ echo esc_attr( sprintf( __( "Describe your %s. Say something about why you created it or why it's special.", 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?>" class="woocl-editdescription"><?php echo esc_html( $coll_content );?></textarea>
	     			<?php } ?>
	     		</div>
	     	</div>
	  </div><!--- end woocl-collection-info -->
	  <div class="woocl-clear"></div>
	  <div class="woocl-items">
	  <?php
		if(!empty($coll_items)) {?>
	
	  		<div class="woocl-collect-item woocl-clearfix">
	  		   <span><?php echo esc_html( $coll_item_total );?></span><span><?php esc_html_e('items','doket-collections-wishlist-for-woocommerce');?></span>
	  		</div>
	  		<div class="woocl-headerseparator">|</div>
	 <?php }?>
	  		<div class="woocl-delete">
	  		<span><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Delete this %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
	  		</div>		 
	  </div><!--- end woocl-items -->
	  	
	  <div class="woocl-update">	
	  		<div class="woocl-lastupdated">
	  		<span class="woocl-lastupdated-label"><?php esc_html_e('Last updated: ','doket-collections-wishlist-for-woocommerce');?></span>
	  		<span class="woocl-collection-updated"><?php echo esc_html( $coll_modified_date );?></span>
	  		</div>
	  </div>	<!--- end woocl-update -->
	  <div class="woocl-clear"></div>
	  <div class="woocl-collections">
		<?php
		if(!empty($coll_items)) {
			
			foreach ($coll_items as $key=>$coll_item) {
				 do_action('woo_cll_edit_collection_data', $coll_item, $coll_item_total,$col_count );
				 $col_count++;
			}
	
		} else {
	
			$content = '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			
			/* translators: %s: Collection label, singular */
			$content .= sprintf( esc_html__( 'You dont have any %s Items.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
			
			$content .= '</p></div>';
			
			echo wp_kses_post( $content );
			
		} ?>
	  </div>
	  <div class="woocl-clear"></div>
	</form>
</div><!--- end woocl-coolection --> 
 
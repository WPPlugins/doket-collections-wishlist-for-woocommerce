<?php

/**
 * Template For Add To Collection Content
 * 
 * Handles to return design add to collection Content popup
 * 
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/add-to-collection/add-to-collection-content.php
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.

global $woo_cll_model;

//Get meta prefix
$prefix = WOO_CLL_META_PREFIX;

//Get Placeholder of collection
/* translators: %s: Collection label, singular */
$coll_placeholder = sprintf( __('Give your %s title.', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ); //raw, escaped at output below
?>
		
<div class="woocl-left-part">
	<div class="woocl-viewport">
		 <img src="<?php echo esc_url( $product_imgurl ); ?>" alt="image" />
	</div>
</div><!-- end of left-part -->

<input type="hidden" value="<?php echo absint( $product_id );?>" class="woo-cll-collproduct_id">

<div class="woocl-right-part">
	<div class="woocl-colwItem"><p><?php echo esc_html( $product_disc );?></p>
		<?php if( !empty( $product_variation ) ) {
			echo '<div class="woocl-item-variation">' . wp_kses_post( $product_variation ) . '</div>';
		}?>
	</div>
	<div class="woocl-dropdown">
		<select name="woo-cll-coll_list" id="woo-cll-coll_list" class="woocl-custom-options">
			<option value=""><?php esc_html_e('Please Select', 'doket-collections-wishlist-for-woocommerce');?></option>
			<?php
				foreach( $collections_data as $collection ) {
					$option_disabled = ! empty( $collection['option_element'] ) ? ' disabled="disabled"' : '';
					$option_class    = ! empty( $collection['icon_class'] ) ? ' class="prv"' : '';
					echo '<option' . disabled( ! empty( $collection['option_element'] ), true, false ) . ( ! empty( $collection['icon_class'] ) ? ' class="prv"' : '' ) . ' value="' . absint( $collection['ID'] ) . '">' . esc_html( $collection['post_title'] ) . '</option>';
			 } ?>
		</select>
		<div id="woo-cll-atc-msg"></div>
	</div><!-- end of selection-->
	<?php do_action( 'woo_cll_add_to_collection_popup_select_collection_after', $user_ID, $collections_data ); ?>
	<div class="woocl-colwcreate" >
			<table class="woocl-colwCreateFields">
				<tbody>
					<tr>
						<td class="woocl-txt woocl-row-area">
							<input id="woocl-colwname" type="text" value="<?php echo esc_attr( $coll_placeholder );?>" maxlength="68" class="woocl-colwName" onfocus="if (this.value == '<?php echo esc_js( $coll_placeholder );?>') {this.value = '';}" onblur="if (this.value == '') {this.value = '<?php echo esc_js( $coll_placeholder );?>';}" name="title">
							<div class="woocl-clnwbtn">
								<button id="woo-cll-createbtn" class="creBtn woocl-btn btn-m btn-prim" type="button"><?php esc_html_e('Create', 'doket-collections-wishlist-for-woocommerce');?></button>
					 			<div class="woo_cll_loader">
							 		<img src="<?php echo esc_url( WOO_CLL_IMG_URL ).'/woo-cll-loader.gif';?>" class="woo_cll_loader_img">
							 		<span class="woo_cll_updating_msg"><?php esc_html_e('Creating...','doket-collections-wishlist-for-woocommerce');?></span>
					 			</div>
							</div>
						</td>
					</tr>
					<tr class="woocl-colwnoborder">
						<td colspan="2">
							<div id="woo-cll-create-msg"></div>
						</td>
					</tr>
				</tbody>
			</table>
	</div><!-- end of colwcreate-->
	
	<div class="woocl-textarea">
		<textarea rows="6" id="woo-cll-coll_disc" name="woo-cll-coll_disc" onfocus="if (this.value == '<?php esc_html_e('Enter a description. Say why you chose this item or why you love it.', 'doket-collections-wishlist-for-woocommerce');?>') {this.value = '';}" onblur="if (this.value == '') {this.value = '<?php esc_html_e('Enter a description. Say why you chose this item or why you love it.', 'doket-collections-wishlist-for-woocommerce');?>';}"><?php esc_html_e('Enter a description. Say why you chose this item or why you love it.', 'doket-collections-wishlist-for-woocommerce');?></textarea>
	</div>
</div><!-- end of right-part-->
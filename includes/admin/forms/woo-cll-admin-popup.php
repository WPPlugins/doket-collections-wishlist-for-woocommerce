<?php 

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Shortocde UI
 *
 * This is the code for the pop up editor.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
?>

<div class="woo-cll-popup-content">

	<div class="woo-cll-header-popup">
		<div class="woo-cll-popup-header-title"><?php esc_html_e( 'Add Shortcodes', 'doket-collections-wishlist-for-woocommerce' );?></div>
		<div class="woo-cll-popup-close"><a href="javascript:void(0);" class="woo-cll-popup-close-button"><img src="<?php echo esc_url( WOO_CLL_IMG_URL );?>/close_icon.png"></a></div>
	</div>
	<div class="woo-cll-popup-error"><?php esc_html_e( 'Select a Shortcode', 'doket-collections-wishlist-for-woocommerce' );?></div>
	<div class="woo-cll-popup-container">
		<table class="form-table">
			<tbody>
				<tr>
					<th scope="row">
						<label><?php esc_html_e( 'Select a Shortcode', 'doket-collections-wishlist-for-woocommerce' );?></label>		
					</th>
					<td>
						<select class="wc-enhanced-select woo-cll-select-box woo-cll-icon-select" id="woo_cll_shortcode">				
							<option value="woo_cll_add_to_collection"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Add to %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></option>
							<option value="woo_cll_collections"><?php echo esc_html( woo_cll_get_label_plural() );?></option>
							<option value="woo_cll_featured_collections"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'Featured %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></option>
							<option value="woo_cll_my_collections"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'My %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></option>
						</select>		
					</td>
				</tr>
			</tbody>
		</table>

		<div id="woo_cll_add_to_collection_wrap" class="woo-cll-shortcodes-options">
			<table class="form-table">
				<tbody>
					<tr>
						<th scope="row">
							<label for="woo_cll_add_to_collection_id">
								<?php echo esc_html( apply_filters( 'woo_cll_change_select_product_label', __( 'Select a Product', 'doket-collections-wishlist-for-woocommerce' ) ) );?>
							</label>		
						</th>
						<td>
							
							<select class=" <?php echo esc_attr( apply_filters('woo_cll_product_search_class','wc-product-search') ); ?> woo-cll-admin-product-search-width " id="woo_cll_add_to_collection_id" name="woo_cll_add_to_collection_id" data-placeholder="<?php echo esc_attr( apply_filters( 'woo_cll_change_select_product_label', __( 'Search for a product&hellip;', 'doket-collections-wishlist-for-woocommerce' ) ) ); ?>" data-action="woocommerce_json_search_products_and_variations"></select>
							<br/><span class="description label-description"><?php /* translators: %s: Collection label, singular (lowercase) */ echo esc_html( sprintf( __( 'Here you can select product which you want to add to %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular(true) ) );?></span>							
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="woo_cll_add_to_collection_text"><?php esc_html_e( 'Button Text', 'doket-collections-wishlist-for-woocommerce' );?></label>		
						</th>
						<td>
							<input type="text" value="" class="regular-text woo-cll-icon-select" id="woo_cll_add_to_collection_text"><br />
							<span class="description label-description"><?php /* translators: 1: Collection label, singular, 2: Collection label, singular; in the next text, %s: Collection label, plural */ echo esc_html( sprintf( __( 'Add custom text for "Add to %1$s". Default is: Add to %2$s. Available template tag is :', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular(),woo_cll_get_label_singular() ) ) .'<br /><code>{no_of_collections}</code> - '.esc_html( sprintf( __( 'display the no of %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="woo_cll_add_to_collection_type"><?php esc_html_e( 'Button / Link Type', 'doket-collections-wishlist-for-woocommerce' );?></label>		
						</th>
						<td>
							<select class="wc-enhanced-select woo-cll-select-box woo-cll-icon-select" id="woo_cll_add_to_collection_type">
								<option value="default"><?php esc_html_e( 'Default', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="button"><?php esc_html_e( 'Button', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="link"><?php esc_html_e( 'Link', 'doket-collections-wishlist-for-woocommerce' );?></option>
							</select><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Here you can select "add to %s" button/link type.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="woo_cll_add_to_collection_link_icon"><?php esc_html_e( 'Icon', 'doket-collections-wishlist-for-woocommerce' );?></label>		
						</th>
						<td>
							<select class="wc-enhanced-select woo-cll-select-box woo-cll-icon-select" id="woo_cll_add_to_collection_link_icon" name="woo_cll_add_to_collection_link_icon">
								<option value=""><?php esc_html_e( 'None', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="fa fa-star"><?php esc_html_e( 'Star', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="fa fa-gift"><?php esc_html_e( 'Present', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="fa fa-plus"><?php esc_html_e( 'Add', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="fa fa-bookmark"><?php esc_html_e( 'Bookmark', 'doket-collections-wishlist-for-woocommerce' );?></option>
								<option value="fa fa-heart"><?php esc_html_e( 'Heart', 'doket-collections-wishlist-for-woocommerce' );?></option>
						  	</select><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Select an icon that you want to display next to the add to %s button/link.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
						</td>
					</tr>
				</tbody>
			</table>
		</div><!--.woo-cll-popup-box-type-->
		
		<div id="woo_cll_featured_coll_wrap" class="woo-cll-shortcodes-options">
			<table class="form-table">
				<tbody>
					<tr>
						<th scope="row">
							<label for="woo_cll_featured_colls_title"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Featured %s Title', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></label>		
						</th>
						<td>
							<input type="text" value="" class="regular-text woo-cll-icon-select" id="woo_cll_featured_colls_title"><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Enter Featured %s Title.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="woo_cll_no_of_coll"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'Number of %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></label>		
						</th>
						<td>
							<input type="text" value="" class="small-text" id="woo_cll_no_of_coll"><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Enter a number of %s you want to display.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
						</td>
					</tr>
				</tbody>
			</table>
		</div><!--.woo-cll-popup-box-type-->
		
		<div id="woo_cll_my_collections_wrap" class="woo-cll-shortcodes-options">
			<table class="form-table">
				<tbody>
					<tr>
						<th scope="row">
							<label for="woo_cll_my_colls_title"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'My %s Title', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></label>		
						</th>
						<td>
							<input type="text" value="" class="regular-text woo-cll-icon-select" id="woo_cll_my_colls_title"><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Enter My %s Title.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></span>
						</td>
					</tr> 
					<tr>
						<th scope="row">
							<label for="woo_cll_show_all_colls_count"><?php /* translators: %s: Collection label, singular */ echo esc_html( sprintf( __( 'Display %s\'s Count', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) );?></label>		
						</th>
						<td>
							<input type="checkbox" value="1" id="woo_cll_show_all_colls_count"><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'Check this box if you want to display total number of %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></span>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="woo_cll_show_all_colls_link"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'Display "See All %s" Link', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></label>		
						</th>
						<td>
							<input type="checkbox" value="1" id="woo_cll_show_all_colls_link"><br />
							<span class="description label-description"><?php /* translators: %s: Collection label, plural */ echo esc_html( sprintf( __( 'Check this box if you want to display link for "See All %s".', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) );?></span>
						</td>
					</tr>
				</tbody>
			</table>
		</div><!--.woo-cll-popup-box-type-->
		
		<div id="woo_cll_insert_container" >
			<input type="button" class="button-secondary" id="woo_cll_insert_shortcode" value="<?php esc_html_e( 'Insert Shortcode', 'doket-collections-wishlist-for-woocommerce' ); ?>">
		</div>
		 
	</div>	
	
</div><!--.woo-cll-popup-content-->
<div class="woo-cll-popup-overlay"></div><!--.woo-cll-popup-overlay-->
<?php
/**
 * Uninstall
 *
 * Runs when the plugin is deleted from the Plugins screen. Collections and
 * settings are removed only when "Delete Options" is ticked under
 * WooCommerce > Settings > Collections > Misc Settings.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) exit;

if ( 'yes' !== get_option( 'woo_cll_delete_options' ) ) {
	return;
}

//Collections and their items
$woo_cll_post_ids = get_posts( array(
	'post_type'			=> array( 'woo_cll_collections', 'woo_cll_coll_item' ),
	'post_status'		=> 'any',
	'posts_per_page'	=> -1,
	'fields'			=> 'ids',
) );

foreach ( $woo_cll_post_ids as $woo_cll_post_id ) {
	wp_delete_post( $woo_cll_post_id, true );
}

//Settings
$woo_cll_options = array(
	'woo_cll_add_to_collection_btn_text', 'woo_cll_add_to_collection_btn_type', 'woo_cll_add_to_collection_link_icon',
	'woo_cll_coll_items_page', 'woo_cll_coll_lists_page', 'woo_cll_collection_author_text', 'woo_cll_collection_subtitle_text',
	'woo_cll_delete_options', 'woo_cll_display_product_collections_text', 'woo_cll_edit_collection_text',
	'woo_cll_enable_editor_coll_desc', 'woo_cll_enable_follow_coll_author', 'woo_cll_enable_sorting_on_collection_items',
	'woo_cll_enable_sorting_on_collections', 'woo_cll_enable_woo_myaccount_page', 'woo_cll_endpoints_signature',
	'woo_cll_guest_options', 'woo_cll_no_of_col_items_list', 'woo_cll_no_of_my_collection_items', 'woo_cll_pagination_options',
	'woo_cll_scroll_options', 'woo_cll_set_option', 'woo_cll_sharing_copy_link', 'woo_cll_sharing_email', 'woo_cll_sharing_facebook',
	'woo_cll_sharing_pinterest', 'woo_cll_sharing_twitter', 'woo_cll_sharing_whatsapp', 'woo_cll_sort_collection_by',
	'woo_cll_sort_collection_item_by', 'woo_cll_view_collection_text', 'woocommerce_woo_cll_collection_share_notification_settings',
);

foreach ( $woo_cll_options as $woo_cll_option ) {
	delete_option( $woo_cll_option );
}

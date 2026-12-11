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

global $wp;

$message		= woo_cll_messages();
$author_slug	= woo_cll_get_slug( 'author' );

if( !empty( $collections ) ) {//If collection is not empty
 	
	foreach( $collections as $key => $collection ) {
		
		do_action( 'woo_cll_collection_listing_data', $collection, $user_id, $col_count);
		$col_count++;
	}
	 
} else {
	
	$no_coll_message = $content = '';
	
	if( is_account_page() || !empty(  $wp->query_vars[$author_slug] ) ) {
		$no_coll_message = isset( $message['no_user_coll_found'] ) ? $message['no_user_coll_found'] : '';
	} else {
		$no_coll_message = isset( $message['no_coll_found'] ) ? $message['no_coll_found'] : '';

		//Get Guest option
		$cl_guest_options = get_option( 'woo_cll_guest_options' );

		if( !is_user_logged_in() && $cl_guest_options != 'yes' ){
			$no_coll_message = $message['no_access_rights'];
		}
	}
	
	if( !empty( $no_coll_message ) ) {
		
		$content = '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
		$content .= $no_coll_message;
		$content .= '</p></div>';
	}
	
	echo wp_kses_post( $content );

}
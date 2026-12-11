<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Misc Functions
 * 
 * All misc functions handles to  
 * different functions 
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

/**
 * Create a token for logged out users
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_create_token( $coll_id = '' ) {

	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;
	
	// if user is not logged in, we check to see if they already have a token.
	// If not, we create a token and store it as a cookie
	// Each list that is created will have this token stored with it
	if ( ! is_user_logged_in() ) {
		$cl_token = woo_cll_get_list_token();

		if ( $cl_token ) {
			update_post_meta( $coll_id, $prefix.'cl_token', $cl_token );
		}
		else {
			// append their first Collection id to the front of the timestamp. The list ID auto increments and will always be unique
			$cl_token 		= $coll_id . time() . wp_generate_password( 20, false ); // random part, so the token cannot be guessed from the collection id and its date
			$token_expire 	= apply_filters( 'woo_cll_token_expire', time()+3600*24*30 );

			wc_setcookie( 'woo_cll_token', $cl_token, $token_expire, is_ssl(), true ); //httponly, the token proves who owns a guest collection
			// store woo_cll_token against list with the same time stamp
			// we'll use this to verify that this belongs to the user
			update_post_meta( $coll_id, $prefix.'cl_token', $cl_token );

		}

		return $cl_token;
	}

}

/**
 * Check if the list belongs to the current user.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
*/
function woo_cll_is_users_list( $coll_id = '', $for_edit = false ) {

	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;

	$return	= false;

	$list = get_post( $coll_id );
	$current_user_id = get_current_user_id();

	//Get collection view page end point
	$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
	$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

	//Get collection edit end point
	$woo_cll_edit_slug	= get_option( 'woo_cll_edit_collection_text' );
	$woo_cll_edit_slug	= trim( $woo_cll_edit_slug ) != '' ? $woo_cll_edit_slug : 'edit-collection';

	if ( ! ( get_query_var( $woo_cll_edit_slug ) || get_query_var( $woo_cll_view_slug ) ) ) { // should only be on view or edit page

		$return = false;

	} else {

		if ( is_user_logged_in() && (int) $list->post_author === $current_user_id ) { // logged in users

			$return = true;

		} elseif( !is_user_logged_in() && $for_edit && !empty( $list->post_author ) ) {//hide edit coll button for guest user and aollecion author is not blank
			
			$return = false;
			
		} elseif ( !is_user_logged_in() ) { // non logged in users

			// get token
			$cl_token = woo_cll_get_list_token();
			$cl_token = isset( $cl_token ) ? $cl_token : '';

			if ( $cl_token ) {

				// get custom meta of post
				$current_list_token = get_post_meta( $coll_id, $prefix.'cl_token', true );

				if ( $cl_token === $current_list_token ) { // if token matches the woo_cll_token then this list belongs to user
					$return = true;
				}
			}
		}
	}

	return apply_filters( 'woo_cll_is_users_list', $return, $coll_id );
}

/**
 * Retrieve a saved wish list token. Used in validating wish list
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_list_token() {

	if( ! is_user_logged_in() ) {
		$cl_token = isset( $_COOKIE['woo_cll_token'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['woo_cll_token'] ) ) : null;

		return apply_filters( 'woo_cll_get_list_token', $cl_token );
	}
		
	return null;
}

/**
 * Allowed collection list sort keys.
 *
 * @return array
 */
function woo_cll_get_allowed_sort_keys() {
	return array(
		'menu_order title-asc',
		'menu_order title-desc',
		'date-asc',
		'date-desc',
		'title-asc',
		'title-desc',
	);
}

/**
 * Convert a value ( a real boolean, or a shortcode attribute string ) to a boolean.
 *
 * Same result as wp_validate_boolean(), which needs WordPress 5.5,
 * while the plugin supports WordPress 5.0 and later.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_validate_boolean( $value ) {

	if ( is_bool( $value ) ) {
		return $value;
	}

	if ( is_string( $value ) && 'false' === strtolower( $value ) ) {
		return false;
	}

	return (bool) $value;
}

/**
 * Sanitize and validate a sort request parameter.
 *
 * @param string       $sort         Raw sort value.
 * @param array|null   $allowed_keys Allowed sort keys.
 * @return string
 */
function woo_cll_sanitize_sort_param( $sort, $allowed_keys = null ) {
	if ( null === $allowed_keys ) {
		$allowed_keys = woo_cll_get_allowed_sort_keys();
	}

	$sort = sanitize_text_field( wp_unslash( $sort ) );

	return in_array( $sort, $allowed_keys, true ) ? $sort : '';
}

/**
 * Convert a validated sort key into WP_Query order args.
 *
 * @param string $sort Validated sort key.
 * @return array
 */
function woo_cll_get_query_order_from_sort( $sort ) {
	$orderby = 'date';
	$order   = 'DESC';

	if ( empty( $sort ) ) {
		return array(
			'orderby' => $orderby,
			'order'   => $order,
		);
	}

	$parts   = explode( '-', $sort );
	$orderby = ! empty( $parts[0] ) ? $parts[0] : $orderby;
	$order   = ! empty( $parts[1] ) && 'ASC' === strtoupper( $parts[1] ) ? 'ASC' : 'DESC';

	return array(
		'orderby' => $orderby,
		'order'   => $order,
	);
}

/**
 * Get the sort option the visitor selected in the sort form.
 *
 * The value comes from the registered woo_cll_sort query var, which
 * WordPress reads from the URL. Sorting only changes the display order
 * and saves nothing. A sort key that is not in the allowed list falls
 * back to the default sorting.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_requested_sort() {

	$sort = get_query_var( 'woo_cll_sort' );

	if ( empty( $sort ) || ! is_scalar( $sort ) ) {
		return '';
	}

	return woo_cll_sanitize_sort_param( (string) $sort );
}

/**
 * Apply validated sort values to a WP_Query args array.
 *
 * @param array  $args Query args.
 * @param string $sort Raw sort value.
 */
function woo_cll_apply_sort_to_query_args( &$args, $sort ) {
	$sort = woo_cll_sanitize_sort_param( $sort );

	if ( empty( $sort ) ) {
		return;
	}

	$order_parts       = woo_cll_get_query_order_from_sort( $sort );
	$args['orderby']   = $order_parts['orderby'];
	$args['order']     = $order_parts['order'];
}

/**
 * Get lists by specific user (author)
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_guest_lists( $cl_token ) {

	global $woo_cll_model;

	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;

	//Arguments for get guest collections
	$args	= array(
					'post_status'	=> array( 'publish', 'private' ),
					'meta_query'	=> array(
											array( 
												'key' 	=> $prefix.'cl_token', 
												'value' => $cl_token
												)
											)
				);

	//Get collections
	$lists	= $woo_cll_model->woo_cll_get_collections( $args );

	if ( $lists )
		return $lists;

	return null;
}

/**
 * Get All Messages
 * 
 * Handle to get all messages
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_messages() {

	$messages = array(
		/* translators: %s: Collection label, singular (lowercase) */
		'must_login' 			=> sprintf( esc_html__( "Sorry, you need to be logged in to edit %s items.", 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'create_must_login' 	=> sprintf( esc_html__( 'You need to be logged in to your account to create a %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'can_not_add_product' 	=> sprintf( esc_html__( 'Sorry, you can\'t add this product to %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, plural (lowercase) */
		'no_more_coll' 			=> sprintf( esc_html__( "No more %s to load.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_plural( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'no_more_coll_item'		=> sprintf( esc_html__( "No more %s items to load.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular */
		'no_coll_found'			=> sprintf( esc_html__( 'Sorry, No %s Found.', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ),
		'no_access_rights'		=> esc_html__( 'Sorry, you need to be logged in to access this page.', 'doket-collections-wishlist-for-woocommerce'),
		/* translators: %s: Collection label, plural */
		'no_user_coll_found'	=> sprintf( esc_html__( 'You currently have no %s.', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_plural() ),
		/* translators: %s: Collection label, singular */
		'no_coll_item_found'	=> sprintf( esc_html__( 'No %s Item Found.', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ),
		/* translators: %s: Collection label, singular (lowercase) */
		'no_item_found' 		=> sprintf( esc_html__( "There is no products for this %s.","doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'coll_valid_error' 		=> sprintf( esc_html__( "Please enter valid title of the %s.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'coll_empty_error' 		=> sprintf( esc_html__( "Please enter title of the %s.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'coll_selection_error' 	=> sprintf( esc_html__( "Please select any %s to add product.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		'email_error' 			=> esc_html__( "Please enter your email address.", "doket-collections-wishlist-for-woocommerce"),
		'email_valid_error' 	=> esc_html__( "Please enter a valid email address.", "doket-collections-wishlist-for-woocommerce"),
		'email_fri_error' 		=> esc_html__( "Please enter one or more email addresses.", "doket-collections-wishlist-for-woocommerce"),
		'email_fri_valid_error' => esc_html__( "You must enter a valid email, or comma separate multiple emails.", "doket-collections-wishlist-for-woocommerce"),
		/* translators: %d: Maximum number of email addresses */
		'email_fri_max_error'	=> sprintf( esc_html__( "You can share with a maximum of %d email addresses at a time.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_share_email_max_recipients() ),
		'email_share_wait'		=> esc_html__( "Please wait a minute before sharing again.", "doket-collections-wishlist-for-woocommerce"),
		'email_share_denied'	=> esc_html__( "Sorry, this cannot be shared by email.", "doket-collections-wishlist-for-woocommerce"),
		'add_cart_success'		=> esc_html__( "Added successfully to your cart.", "doket-collections-wishlist-for-woocommerce"),
		/* translators: %s: Collection label, singular */
		'confirm_delete' 		=> sprintf( esc_html__( "Click OK to delete product from this %s.","doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular() ),
		/* translators: %s: Collection label, singular (lowercase) */
		'empty_coll_id' 		=> sprintf( esc_html__( 'Sorry, you need to pass %s id in URL.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'coll_not_available' 	=> sprintf( esc_html__( 'Sorry, This %s is no longer available.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		'user_not_available' 	=> esc_html__( 'Sorry, This user is no longer available.', 'doket-collections-wishlist-for-woocommerce' ),
		/* translators: %s: Collection label, singular (lowercase) */
		'prevent_edit_access' 	=> sprintf( esc_html__( "Sorry, you don't have access to edit this %s items.", 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'prevent_add_access' 	=> sprintf( esc_html__( "Sorry, you don't have access to add items in this %s.", 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'already_added' 		=> sprintf( esc_html__( "Product already added to this %s", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular( true ) ),
		/* translators: %1$s: Collection label, singular (lowercase) */
		'coll_already_exist' 	=> sprintf( esc_html__( 'Sorry, you already have a %1$s with that name. Choose another name, or add this item to your existing %1$s.', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular */
		'coll_create_success' 	=> sprintf( esc_html__( '%s created successfully', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
		'something_wrong' 		=> esc_html__( 'Something wrong, try again.', 'doket-collections-wishlist-for-woocommerce' ),
		'save_success' 			=> esc_html__( 'Save Successfully.', 'doket-collections-wishlist-for-woocommerce' ),
		/* translators: %s: Collection label, singular (lowercase) */
		'product_unselect' 		=> sprintf( esc_html__( 'Please select any product to add product to this %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'add_product_success' 	=> sprintf( esc_html__( 'Product added successfully to %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
		/* translators: %s: Collection label, singular (lowercase) */
		'must_choose_product_option' 	=> sprintf( esc_html__( 'Please select some product options before adding this product to your %s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular( true ) ),
	);

	return apply_filters( 'woo_cll_messages', $messages );
}

/**
 * Get Default Labels
 * 
 * Handle to get default labels
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.1.5
 */
function woo_cll_get_default_labels() {

	//Terminology is fixed in the lite version
	$defaults = array(
		'singular'	=> esc_html__( 'Collection', 'doket-collections-wishlist-for-woocommerce' ),
		'plural'	=> esc_html__( 'Collections', 'doket-collections-wishlist-for-woocommerce')
	);

	return apply_filters( 'woo_cll_default_labels', $defaults );
}

/**
 * Get Singular Label
 * 
 * Handle to get singular label
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_label_singular( $lowercase = false ) {
	$defaults = woo_cll_get_default_labels();
	return ($lowercase) ? strtolower( $defaults['singular'] ) : $defaults['singular'];
}

/**
 * Get Plural Label
 * 
 * Handle to get plural label
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_label_plural( $lowercase = false ) {
	$defaults = woo_cll_get_default_labels();
	return ( $lowercase ) ? strtolower( $defaults['plural'] ) : $defaults['plural'];
}

/**
 * Check Add Collection Should Display
 * 
 * Handle to check that add to collection
 * page is display on that page or not
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_is_enable_collection_button( $page_id = '' ) {
	
	$enable_collection = false;
	
	if( is_shop() || is_product_category() || is_product_tag() || is_product() ) {
		$enable_collection = true;
	}
	
	return apply_filters( 'woo_cll_is_enable_collection_button', $enable_collection, $page_id );
}

/**
 * Check It IS Collection
 * 
 * Handle to check it is collection or not
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_is_collection( $collection_id = '' ) {
	
	$coll_post_type	= WOO_CLL_POST_TYPE_COLL;
	$is_collection	= false;
	
	if( !empty( $collection_id ) ) { 
	
		$collection	= get_post( $collection_id );
		
		if( !empty( $collection ) ) {
			if( isset( $collection->post_type ) && $collection->post_type == $coll_post_type ) {
				$is_collection	= true;
			}
		}
	}
	return apply_filters( 'woo_cll_is_collection', $is_collection, $collection_id );
}

/**
 * Check if we're on a valid certain page
 * 
 * Handle to check if we're on a valid certain page
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_is_invalid_page( $page = '' ) {
	
	global $wp;

	//Get collection view page end point
	$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
	$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

	//Get collection edit end point
	$woo_cll_edit_slug	= get_option( 'woo_cll_edit_collection_text' );
	$woo_cll_edit_slug	= trim( $woo_cll_edit_slug ) != '' ? $woo_cll_edit_slug : 'edit-collection';

	//Get user endpoint
	$woo_cll_user_slug	= get_option( 'woo_cll_collection_author_text' );
	$woo_cll_user_slug	= trim( $woo_cll_user_slug ) != '' ? $woo_cll_user_slug : 'collection-author';
	
	$id	= woo_cll_get_collection_page_id();
	
	if ( is_page( $id ) ) {
		
		switch ( $page ) {
			case $woo_cll_view_slug :
				if( isset( $wp->query_vars[$woo_cll_view_slug] ) && empty( $wp->query_vars[$woo_cll_view_slug] ) ) {
					return true;
				}
				break;
			case $woo_cll_edit_slug :
				if( isset( $wp->query_vars[$woo_cll_edit_slug] ) && empty( $wp->query_vars[$woo_cll_edit_slug] ) ) {
					return true;
				}
				break;
			case $woo_cll_user_slug :
				if( isset( $wp->query_vars[$woo_cll_user_slug] ) && empty( $wp->query_vars[$woo_cll_user_slug] ) ) {
					return true;
				}
				break;
		}
	}
	
	return false;
}

/**
 * Maximum number of recipients for one share by email
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_share_email_max_recipients() {

	return max( 1, absint( apply_filters( 'woo_cll_share_email_max_recipients', 5 ) ) );
}

/**
 * Seconds a visitor must wait between two shares by email
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_share_email_interval() {

	return absint( apply_filters( 'woo_cll_share_email_interval', MINUTE_IN_SECONDS ) );
}

/**
 * Check whether the current visitor may share a collection by email
 *
 * Public collections can be shared by anyone, private ones only by their owner.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_user_can_share_collection( $coll_id ) {

	$coll_id = absint( $coll_id );
	$post    = $coll_id ? get_post( $coll_id ) : null;

	if ( ! $post || WOO_CLL_POST_TYPE_COLL !== $post->post_type ) {
		return false;
	}

	$can_share = ( 'publish' === $post->post_status ) || woo_cll_user_owns_collection( $coll_id );

	return (bool) apply_filters( 'woo_cll_user_can_share_collection', $can_share, $coll_id );
}

/**
 * Validate emails used in the email share box
 *
 * Handle to validate emails used in the email share box
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_validate_share_emails( $emails = '' ) {

	$emails = array_filter( array_map( 'trim', explode( ',', $emails ) ) );

	if ( empty( $emails ) ) {
		return null;
	}

	//limit the recipients per share, the same address twice counts once
	if ( count( array_unique( array_map( 'strtolower', $emails ) ) ) > woo_cll_get_share_email_max_recipients() ) {
		return null;
	}

	foreach ( $emails as $email ) {
		if ( ! is_email( $email ) ) {
			return null;
		}
	}

	return true;
}

/**
 * Get Collection Share URL
 * 
 * Handle to get collection share URL
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_collection_share_url( $collecion_id = '' ) {
	
	$share_url	= '';
	
	if( !empty( $collecion_id ) ) {
		
		//Get shortlink for share
		$share_url	= wp_get_shortlink( $collecion_id );
	}
	
	return apply_filters( 'woo_cll_collection_share_url', $share_url, $collecion_id );
}

/**
 * Get Product url
 * 
 * Handle to get Product url by id
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_product_url( $product_id = '' ) {	
		
	$product_url	= '';
	if( !empty( $product_id ) ) {
		$PostType = get_post_type($product_id);
		//Get product data
		$_product   = woo_cll_wc_get_product( $product_id );
		
		if ( $PostType == 'product' || $PostType == 'product_variation' ) {
			$_product_id = $_product->get_id();
		} else {
			$_product_id = $_product->ID;
		}
		
		//Get product page URL
		$product_url	= get_permalink( $_product_id );
		
		if($PostType == 'product'){
			//Check is varible product
			if( $_product->is_type( 'variation' ) || $_product->is_type( 'variable' ) ) {

				//Get object of product variation class
				$product_variation_list	= wc_get_product( $product_id );
				$variation_data = $product_variation_list->get_variation_attributes();
				
				foreach ( $variation_data as $key => $value ) {	
							
					$product_url = add_query_arg( $key , $value, $product_url );			
				}
			}
		}
	}
	
	return apply_filters( 'woo_cll_get_product_url', $product_url, $product_id );
}

/**
 * Get Product Title
 * 
 * Handle to get Product Title by id
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_product_title( $product_id = '' ) {

	$product_title	= '';
	
	if( !empty( $product_id ) ) {

		$PostType = get_post_type($product_id);

		if($PostType == 'product'){
			//Get product data
			$_product   = woo_cll_wc_get_product( $product_id );		
			//Get Product Title
			$product_title	= $_product ? $_product->get_name() : '';
		}else{
			//Get product data
			$postdata   = get_post( $product_id );					
			//Get Product Title
			$product_title	= isset( $postdata->post_title ) ? $postdata->post_title :'';	
		}
	}
	
	return apply_filters( 'woo_cll_get_product_title', $product_title, $product_id );
}

/**
 * Get Product Variation
 * 
 * Handle to get Product Variation by id
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

function woo_cll_get_product_variation( $product_id = '', $flag = true, $coll_product_id = '' ) {

	$variation_data	= '';
	
	if( !empty( $product_id ) ) {

		// Get product
		$product = woo_cll_wc_get_product( $product_id );
		
		if( is_object( $product ) ) {
			$PostType = get_post_type($product_id);
			if($PostType == 'product' || $PostType == 'product_variation'){
				//Check is varible product
				if( $product->is_type( 'variation' ) || $product->is_type( 'variable' ) ) {
		
					//Get object of product variation class
					$product_data	= wc_get_product ( $product_id );

					//get formetted variation
					$variation_data = wc_get_formatted_variation( $product_data->get_variation_attributes(), $flag );
				}
			}else{
				$variation_data =  array();
			}
		}
	}
	
	return apply_filters( 'woo_cll_get_product_variation', $variation_data, $product_id, $flag, $coll_product_id );
}

/**
 * Check is follow plugin activate
 * 
 * Handle check the follow plugin activate or not
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_is_follow_activate() {
	
	$active_follower	= false;
	
	if( class_exists( 'Wpw_Fp_Model' ) ) {
		$active_follower	= true;
	} else {
		$active_follower	= false;
	}
	
	return apply_filters( 'woo_cll_is_follow_activate', $active_follower );
}

/**
 * Get Collection Page ID
 * 
 * Handle to Get Collection Page ID
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_collection_page_id() {
	
	//Get collection page id
	$cl_coll_page_id	= get_option( 'woo_cll_coll_lists_page' );
	
	return apply_filters( 'woo_cll_get_collection_page_id', $cl_coll_page_id );
}

/**
 * Woocommerce Collection Endpoints
 * 
 * Handle to woocommerce collection endpoints
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_endpoint_url( $endpoint, $permalink = '', $value = '' ) {
	
	if ( ! $permalink ) {
		$permalink	= get_permalink();
	}
	
	if ( get_option( 'permalink_structure' ) ) {
		if ( strstr( $permalink, '?' ) ) {
			$query_string = '?' . wp_parse_url( $permalink, PHP_URL_QUERY );
			$permalink    = current( explode( '?', $permalink ) );
		} else {
			$query_string = '';
		}
		$url = trailingslashit( $permalink ) . $endpoint . '/' . $value . $query_string;
	} else {
		$url = add_query_arg( $endpoint, $value, $permalink );
	}
	
	return apply_filters( 'woo_cll_get_endpoint_url', $url );
}

/**
 * Get Collection Per Page Count
 * 
 * Handle to Get Collection Per Page Count
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_collection_per_page_count() {
	
	//Get collection page id
	$per_page_count	= get_option( 'woo_cll_pagination_options' );
	$per_page_count	= !empty( $per_page_count ) ? $per_page_count : WOO_CLL_POST_PER_PAGE;
	
	return apply_filters( 'woo_cll_get_collection_per_page_count', $per_page_count );
}

/**
 * Get Collection Per Page Count
 * 
 * Handle to Get Collection Per Page Count
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.3
 */
function woo_cll_get_collection_column_display() {
	
	//Get column value per page
	$per_page_count	= get_option( 'woo_cll_no_of_col_items_list' );
	$per_page_count	= !empty( $per_page_count ) ? $per_page_count : WOO_CLL_POST_PER_PAGE;
	
	return apply_filters( 'woo_cll_get_collection_column_display', $per_page_count );
}


/**
 * Get No of Collections to display on My Account page
 * under collection sections
 * 
 * Handle to Get No of Collections to disaply from my account page
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_no_of_collection_on_my_account_page() {
	
	//Get no of collection items settings
	$no_of_collections	= get_option( 'woo_cll_no_of_my_collection_items' );
	$no_of_collections	= !empty( $no_of_collections ) ? $no_of_collections : WOO_CLL_NO_OF_MY_COLLECTION_ITEMS;
	
	return apply_filters( 'woo_cll_get_no_of_collection_on_my_account_page', $no_of_collections );
}

/**
 * Get Slug Using Parameter
 * 
 * Handle to Get Slug Using Parameter
 * Like View / Edit / Author
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_get_slug( $param = '' ) {
	
	$slug	= '';
	
	switch ( $param ) {
		
		case 'view' : //Get collection view page end point
			$slug	= get_option( 'woo_cll_view_collection_text' );
			$slug	= trim( $slug ) != '' ? $slug : 'view-collection';
			break;
			
		case 'edit': //Get collection edit end point
			$slug	= get_option( 'woo_cll_edit_collection_text' );
			$slug	= trim( $slug ) != '' ? $slug : 'edit-collection';
			break;
			
		case 'author' : //Get user endpoint
			$slug	= get_option( 'woo_cll_collection_author_text' );
			$slug	= trim( $slug ) != '' ? $slug : 'collection-author';
			break;
	}
	
	return apply_filters( 'woo_cll_get_slug', $slug, $param );
}

/**
 * Add To Collection Button
 * 
 * Handle to Display Add to Collection button
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_add_to_collection_button( $args = array() ) {
	
	global $post, $woo_cll_model, $current_user;

	//Get details
	$prefix 	= WOO_CLL_META_PREFIX;
	$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';
	$product_id	= isset( $post->ID ) ? $post->ID : '';

	//Get add to collection button text with product level override
	$add_to_coll_btn_text 	= get_post_meta( $product_id, $prefix .'add_to_collection_btn_text', true );
	
	if( empty( $add_to_coll_btn_text ) ) {

		$add_to_coll_btn_text	= get_option( 'woo_cll_add_to_collection_btn_text' );
		if( empty( $add_to_coll_btn_text ) ) {
			/* translators: %s: Collection label, singular */
			$add_to_coll_btn_text	= sprintf( esc_html__( 'Add to %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
		}
	}

	//Get add to collection button type with product level override
	$cl_get_button_type 	= get_post_meta( $product_id, $prefix .'add_to_collection_btn_type', true );
	if( empty( $cl_get_button_type ) ) {
		$cl_get_button_type	= get_option( 'woo_cll_add_to_collection_btn_type' );
	}

	// Get button class based on option
	if( $cl_get_button_type == 'default' ) {
		$button_class = (is_single()) ? 'alt button' : 'button';
	} else if( $cl_get_button_type == 'button' ) {
		$button_class = 'woocl-button';
	}

	//Get add to collection button icon with product level override
	$cl_add_to_coll_btn_icon 	= get_post_meta( $product_id, $prefix .'add_to_collection_link_icon', true );
	if( $cl_add_to_coll_btn_icon == 'none' ) {
		$cl_add_to_coll_btn_icon = '';
	} elseif ( empty( $cl_add_to_coll_btn_icon ) ) {
		$cl_add_to_coll_btn_icon	= get_option( 'woo_cll_add_to_collection_link_icon' );
	}

	$defaults	= apply_filters( 'woo_cll_add_to_collection_defaults', 
						array(
								'product_id'			=> $product_id,
								'variation_class'		=> '',
								'button_class'			=> ( isset( $button_class ) ) ? $button_class : '',
								'add_to_coll_btn'		=> $add_to_coll_btn_text,
								'add_to_coll_btnicon'	=> $cl_add_to_coll_btn_icon,
								'icon_position'			=> 'left',
							)
						);
	
	// merge arrays
	$add_to_cll_btn_arg	= apply_filters( 'woo_cll_add_to_collection_button_args', wp_parse_args( $args, $defaults ) );
	
	$PostType = get_post_type($add_to_cll_btn_arg['product_id']);

	//get products
	$product	= woo_cll_wc_get_product( $add_to_cll_btn_arg['product_id'] );
	

	//if product is empty
	if( empty( $product ) ) return;

	//Prevent display add to collection button on shop page for variable product.

	if( is_shop() && $product->is_type( 'variable' ) ) return;

	
	//variation ID
	$variation_id	= isset( $product->variation_id ) ? $product->variation_id : '';
	
	// Product ID
	if ( $PostType == 'product' ) {
		$_product_id = $product->get_id();
	} else {
		$_product_id = $product->ID;
	}
	
	if( !woo_cll_collection_btn_isenable( $_product_id, $variation_id ) ) { // Check add to collection button is enable
		return;
	}

	if($PostType == 'product'){
		//Filter for check condition if there us no add to cart button
		$check	= apply_filters( 'woo_cll_add_to_collection_button_check',
						!( $product->is_purchasable() && $product->is_in_stock() ) && !$product->is_type( 'external' ) , $product );
	}else{
		$check	= apply_filters( 'woo_cll_add_to_collection_button_check_for_post',false);
		
	}
	
	//add to collection not display if there us no add to cart button
	if( $check ) return;
	
	//Product ID
	$product_id	= $add_to_cll_btn_arg['product_id'];

	//Product type
	if ( $PostType == 'product' ) {
		$product_type = $product->get_type();
	} else {
		$product_type = $PostType;
	}
	
	if($PostType == 'product'){
		//Get product type is allowed ot not
		$allow_product_type	= $woo_cll_model->woo_cll_allowed_product_type( $product_id );	
	}else{
		$allow_product_type = apply_filters('woo_cll_allowed_post_type',true,$PostType,$product_id);
	}	
	
	//If this allow product type
	if( $allow_product_type == false ) return;
	
	//set variation class if variable product
	$add_to_cll_btn_arg['variation_class']	= ( empty( $variation_id ) && ( $product_type == 'variable' || $product_type == 'variation' ) ) ? ' woo-cll-add-coll-btn' : '';

	//Replace no of collections template tag
	if( isset( $add_to_cll_btn_arg['add_to_coll_btn'] ) && strpos( $add_to_cll_btn_arg['add_to_coll_btn'], '{no_of_collections}' ) !== false ) {
		$add_to_cll_btn_arg['add_to_coll_btn'] 	= str_replace( '{no_of_collections}', woo_cll_count_product_collections( $product_id ), $add_to_cll_btn_arg['add_to_coll_btn'] );
	}

	$coll_list 	= '';

	//Get product collection text & user login
	$product_colls_text = get_option( 'woo_cll_display_product_collections_text' );
	if ( ! is_shop() && is_user_logged_in() && strpos( $product_colls_text, '{collections}' ) !== false ) {

		//Check if variable product
		if ( $product_type == 'variable' || $product_type == 'variation' ) {

			//Get all child variations
		    $childrens   = $product->get_children();
			$coll_ids    = array();
			$visible_var_ids = array();

		    //Child variations exists
		    if( !empty( $childrens ) ) {
			    foreach ( $childrens as $var_id ) {

			    	$product_variation = wc_get_product( $var_id );

			    	if ( $product_variation && $product_variation->exists() && $product_variation->variation_is_visible() ) {
						$visible_var_ids[] = $var_id;
			        }
			    }

				if ( ! empty( $visible_var_ids ) ) {
					$coll_ids = woo_cll_count_product_collections_for_ids( $visible_var_ids, $user_ID );
				}
			}

			//Check if collections exists
			if( !empty( $coll_ids ) ) {
				echo '<div class="woocl-product-collections woocl-clearfix">';
				foreach( $coll_ids as $key => $coll_id ) {

					$coll_list = '';//Init Default Blank

					if( !empty( $coll_id ) ) {
						foreach( $coll_id as $id ) {

							//Get detail
							$collection_name	= get_the_title( $id );
							$collection_url		= $woo_cll_model->woo_cll_get_collection_item_page_url( $id );
							$coll_list	.= ' <a href="' . esc_url( $collection_url ) . '">' . esc_html( $collection_name ) . '</a>,';
						}
					}

					//Check if collections exists then Display collections message
					if( !empty( $coll_list ) ) {
						echo '<div class="woocl-product-variable-product woocl-product-attribute-' . esc_attr( $key ) . '">';
						echo wp_kses_post( apply_filters( 'woo_cll_display_product_collections_text', str_replace( '{collections}', rtrim( $coll_list, ',' ), $product_colls_text ), $coll_ids ) );
						echo '</div>';
					}
				}
				echo '</div>';
			}

		} else { //For simple products

			//Get collections
			$coll_ids = woo_cll_count_product_collections( $product_id, true, $user_ID );

			if( !empty( $coll_ids ) ) {
				foreach( $coll_ids as $coll_id ) {

					//Get detail
					$collection_name	= get_the_title( $coll_id );
					$collection_url		= $woo_cll_model->woo_cll_get_collection_item_page_url( $coll_id );
					$coll_list	.= ' <a href="' . esc_url( $collection_url ) . '">' . esc_html( $collection_name ) . '</a>,';
				}

				//Display collections message
				echo '<div class="woocl-product-collections woocl-clearfix">';
				echo wp_kses_post( apply_filters( 'woo_cll_display_product_collections_text', str_replace( '{collections}', rtrim( $coll_list, ',' ), $product_colls_text ), $coll_ids ) );
				echo '</div>';
			}
		}
	}

	//create add to collection button
	do_action( 'woo_cll_add_to_collection_button', $add_to_cll_btn_arg );
}

/**
 * Maximum collections per user
 * 
 * Return max number of collaction per user
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.1
 */

/**
 * User's Created Collections
 * 
 * Return number of collection user created
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.1
 */
function woo_cll_count_user_collections( $user_ID, $post_type, $public_only = false ) {

	$total_colls = 0;

	if( !empty( $user_ID ) ) {

		global $wpdb;

		$user_ID   = absint( $user_ID );
		$post_type = sanitize_key( $post_type );

		//Get total colls
		if ( $public_only ) {
			$total_colls = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s AND post_author = %d AND post_status = 'publish'",
				$post_type,
				$user_ID
			) );
		} else {
			$total_colls = $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s AND post_author = %d AND ( post_status = 'publish' OR post_status = 'private' )",
				$post_type,
				$user_ID
			) );
		}

	} else {
		
		$cl_token	= woo_cll_get_list_token();
		$cl_list	= woo_cll_get_guest_lists( $cl_token );
		
		if( !empty( $cl_list ) ){
			$total_colls = count($cl_list);
		}
	}
	return $total_colls;
}

/**
 * Count the number of collections which has product.
 * 
 * return number of collections which has product
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.1.5
 */
function woo_cll_count_product_collections( $productid, $return_ids = false, $user_id = false ) {

	global $wpdb;

	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;

	//Check if product id exists
	if( !empty( $productid ) ) {

		$productid = absint( $productid );
		$user_id   = $user_id ? absint( $user_id ) : 0;

		//Collection ids of the user
		if ( $return_ids && $user_id ) {
			return $wpdb->get_col( $wpdb->prepare(
				"SELECT c.ID FROM {$wpdb->posts} AS c
				INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
				INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
				WHERE c.post_type = %s AND citm.meta_key = %s AND citm.meta_value = %d AND c.post_author = %d",
				WOO_CLL_POST_TYPE_COLLITEMS,
				WOO_CLL_POST_TYPE_COLL,
				$prefix . 'coll_product_id',
				$productid,
				$user_id
			) );
		}

		//Collection ids of everybody
		if ( $return_ids ) {
			return $wpdb->get_col( $wpdb->prepare(
				"SELECT c.ID FROM {$wpdb->posts} AS c
				INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
				INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
				WHERE c.post_type = %s AND citm.meta_key = %s AND citm.meta_value = %d",
				WOO_CLL_POST_TYPE_COLLITEMS,
				WOO_CLL_POST_TYPE_COLL,
				$prefix . 'coll_product_id',
				$productid
			) );
		}

		//No of collections of the user
		if ( $user_id ) {
			return $wpdb->get_var( $wpdb->prepare(
				"SELECT count(*) FROM {$wpdb->posts} AS c
				INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
				INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
				WHERE c.post_type = %s AND citm.meta_key = %s AND citm.meta_value = %d AND c.post_author = %d",
				WOO_CLL_POST_TYPE_COLLITEMS,
				WOO_CLL_POST_TYPE_COLL,
				$prefix . 'coll_product_id',
				$productid,
				$user_id
			) );
		}

		//No of collections of everybody
	  	return $wpdb->get_var( $wpdb->prepare(
			"SELECT count(*) FROM {$wpdb->posts} AS c
			INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
			INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
			WHERE c.post_type = %s AND citm.meta_key = %s AND citm.meta_value = %d",
			WOO_CLL_POST_TYPE_COLLITEMS,
			WOO_CLL_POST_TYPE_COLL,
			$prefix . 'coll_product_id',
			$productid
		) );
	}

	return false;
}

/**
 * Get collection parent IDs that already contain a product for a user.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_collection_parent_ids_for_product( $user_id, $product_id ) {

	global $wpdb;

	$prefix     = WOO_CLL_META_PREFIX;
	$product_id = absint( $product_id );
	$user_id    = absint( $user_id );

	if ( empty( $product_id ) ) {
		return array();
	}

	if ( $user_id ) {
		$parent_ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT cit.post_parent FROM {$wpdb->posts} AS cit
			INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
			INNER JOIN {$wpdb->posts} AS c ON ( c.ID = cit.post_parent )
			WHERE cit.post_type = %s
			AND c.post_type = %s
			AND citm.meta_key = %s
			AND citm.meta_value = %d
			AND c.post_author = %d",
			WOO_CLL_POST_TYPE_COLLITEMS,
			WOO_CLL_POST_TYPE_COLL,
			$prefix . 'coll_product_id',
			$product_id,
			$user_id
		) );
	} else {
		$cl_token = woo_cll_get_list_token();
		if ( empty( $cl_token ) ) {
			return array();
		}

		$parent_ids = $wpdb->get_col( $wpdb->prepare(
			"SELECT cit.post_parent FROM {$wpdb->posts} AS cit
			INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
			INNER JOIN {$wpdb->posts} AS c ON ( c.ID = cit.post_parent )
			INNER JOIN {$wpdb->postmeta} AS cm ON ( c.ID = cm.post_id AND cm.meta_key = %s )
			WHERE cit.post_type = %s
			AND c.post_type = %s
			AND citm.meta_key = %s
			AND citm.meta_value = %d
			AND cm.meta_value = %s",
			$prefix . 'cl_token',
			WOO_CLL_POST_TYPE_COLLITEMS,
			WOO_CLL_POST_TYPE_COLL,
			$prefix . 'coll_product_id',
			$product_id,
			$cl_token
		) );
	}

	return array_map( 'absint', $parent_ids );
}

/**
 * Count collections for multiple product IDs in one query.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_count_product_collections_for_ids( $product_ids, $user_id = false ) {

	global $wpdb;

	$prefix      = WOO_CLL_META_PREFIX;
	$product_ids = array_values( array_filter( array_map( 'absint', (array) $product_ids ) ) );
	$user_id     = $user_id ? absint( $user_id ) : 0;
	$results     = array();

	if ( empty( $product_ids ) ) {
		return $results;
	}

	foreach ( $product_ids as $product_id ) {
		$results[ $product_id ] = array();
	}

	$placeholders = implode( ',', array_fill( 0, count( $product_ids ), '%d' ) );
	$prepare_args = array(
		WOO_CLL_POST_TYPE_COLLITEMS,
		WOO_CLL_POST_TYPE_COLL,
		$prefix . 'coll_product_id',
	);
	$prepare_args = array_merge( $prepare_args, $product_ids );

	if ( $user_id ) {
		$prepare_args[] = $user_id;
		// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, PluginCheck.Security.DirectDB.UnescapedDBParameter -- $placeholders is only a list of %d placeholders, one per product id; all values are passed in $prepare_args.
		$rows = $wpdb->get_results( $wpdb->prepare(
			"SELECT citm.meta_value AS product_id, c.ID AS collection_id
			FROM {$wpdb->posts} AS c
			INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
			INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
			WHERE c.post_type = %s
			AND citm.meta_key = %s
			AND citm.meta_value IN ($placeholders)
			AND c.post_author = %d",
			$prepare_args
		) );
	} else {
		$rows = $wpdb->get_results( $wpdb->prepare(
			"SELECT citm.meta_value AS product_id, c.ID AS collection_id
			FROM {$wpdb->posts} AS c
			INNER JOIN {$wpdb->posts} AS cit ON ( cit.post_type = %s AND c.ID = cit.post_parent )
			INNER JOIN {$wpdb->postmeta} AS citm ON ( cit.ID = citm.post_id )
			WHERE c.post_type = %s
			AND citm.meta_key = %s
			AND citm.meta_value IN ($placeholders)",
			$prepare_args
		) );
	}
	// phpcs:enable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber, PluginCheck.Security.DirectDB.UnescapedDBParameter

	if ( ! empty( $rows ) ) {
		foreach ( $rows as $row ) {
			$product_id = absint( $row->product_id );
			if ( isset( $results[ $product_id ] ) ) {
				$results[ $product_id ][] = absint( $row->collection_id );
			}
		}
	}

	return $results;
}

/**
 * Check Guest Collection Enable Or Not
 * 
 * Handle to check guest collection enable or not
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.1
 */
function woo_cll_get_enable_guest_collection() {
	
	$cl_guest_options	= get_option( 'woo_cll_guest_options' );
	
	if( $cl_guest_options == 'yes' ) {
		$return_value	= true;
	} else {
		$return_value	= false;
	}
	
	return apply_filters( 'woo_cll_get_enable_guest_collection', $return_value );
}

/**
 * Nonces for public-facing collection scripts.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_public_script_nonces() {
	return array(
		'woo_cll_delete_nonce'        => wp_create_nonce( 'woo_cll_collection_delete_nonce' ),
		'item_delete_nonce'          => wp_create_nonce( 'woo_cll_collection_item_delete' ),
		'coverimg_update_nonce'      => wp_create_nonce( 'woo_cll_collection_coverimg_update' ),
		'collection_update_nonce'    => wp_create_nonce( 'woo_cll_collection_update' ),
		'loop_content_nonce'         => wp_create_nonce( 'woo_cll_get_loop_content' ),
		'item_loop_content_nonce'    => wp_create_nonce( 'woo_cll_item_get_loop_content' ),
	);
}

/**
 * Nonces for popup / add-to-collection scripts.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_popup_script_nonces() {
	return array(
		'create_collection_nonce'  => wp_create_nonce( 'woo_cll_create_collection' ),
		'add_product_nonce'        => wp_create_nonce( 'woo_cll_add_product_to_collection' ),
		'email_share_nonce'        => wp_create_nonce( 'woo_cll_coll_item_email_share' ),
		'add_to_cart_nonce'        => wp_create_nonce( 'woo_cll_add_to_cart' ),
		'show_content_nonce'       => wp_create_nonce( 'woo_cll_show_add_to_collection_content' ),
		'item_details_nonce'       => wp_create_nonce( 'woo_cll_coll_item_details' ),
	);
}

/**
 * Nonces for wp-admin collection scripts.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_admin_script_nonces() {
	return array(
		'add_product_nonce'   => wp_create_nonce( 'woo_cll_add_product_to_collection' ),
		'item_delete_nonce'   => wp_create_nonce( 'woo_cll_collection_item_delete' ),
	);
}

/**
 * Nonces for admin settings scripts.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_get_admin_sett_script_nonces() {
	return array();
}

/**
 * Verify whether the current user owns a collection (AJAX-safe).
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_user_owns_collection( $coll_id ) {

	$coll_id = absint( $coll_id );
	if ( ! $coll_id ) {
		return false;
	}

	$post = get_post( $coll_id );
	if ( ! $post || WOO_CLL_POST_TYPE_COLL !== $post->post_type ) {
		return false;
	}

	if ( is_user_logged_in() ) {
		if ( (int) $post->post_author === get_current_user_id() ) {
			return true;
		}
		if ( current_user_can( 'edit_post', $coll_id ) ) {
			return true;
		}
		return false;
	}

	if ( ! woo_cll_get_enable_guest_collection() ) {
		return false;
	}

	$prefix   = WOO_CLL_META_PREFIX;
	$cl_token = woo_cll_get_list_token();
	if ( empty( $cl_token ) ) {
		return false;
	}

	$stored_token = get_post_meta( $coll_id, $prefix . 'cl_token', true );
	return ( $cl_token === $stored_token );
}

/**
 * Check whether the current visitor may view a collection on the front end.
 *
 * Only collection posts can be viewed. A published collection without a password
 * is visible to everyone, a private or password protected collection only to its
 * owner (the logged in author, or the guest whose token matches). Drafts, pending,
 * trashed and other statuses are never shown.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_user_can_view_collection( $coll_id ) {

	$coll_id = absint( $coll_id );
	$post    = $coll_id ? get_post( $coll_id ) : null;

	if ( ! $post || WOO_CLL_POST_TYPE_COLL !== $post->post_type ) {
		$can_view = false;
	} elseif ( 'publish' === $post->post_status && '' === $post->post_password ) {
		$can_view = true;
	} elseif ( in_array( $post->post_status, array( 'publish', 'private' ), true ) ) {

		$post_author = (int) $post->post_author;

		if ( is_user_logged_in() ) {
			//logged in user, only the author
			$can_view = ( $post_author && $post_author === get_current_user_id() );
		} else {
			//guest, only a guest collection with a matching token
			$cl_token    = woo_cll_get_list_token();
			$coll_token  = get_post_meta( $coll_id, WOO_CLL_META_PREFIX . 'cl_token', true );
			$can_view    = ( ! $post_author && ! empty( $cl_token ) && $cl_token === $coll_token );
		}
	} else {
		$can_view = false;
	}

	return (bool) apply_filters( 'woo_cll_user_can_view_collection', $can_view, $coll_id );
}

/**
 * Verify whether the current user owns a collection item.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_user_owns_collection_item( $item_id ) {

	$item_id = absint( $item_id );
	if ( ! $item_id ) {
		return false;
	}

	$post = get_post( $item_id );
	if ( ! $post || WOO_CLL_POST_TYPE_COLLITEMS !== $post->post_type ) {
		return false;
	}

	$parent_id = wp_get_post_parent_id( $item_id );
	if ( ! $parent_id ) {
		return false;
	}

	return woo_cll_user_owns_collection( $parent_id );
}

/**
 * Send a consistent JSON error response for AJAX handlers.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_ajax_deny( $message = '' ) {

	if ( '' === $message ) {
		$messages = woo_cll_messages();
		$message  = isset( $messages['something_wrong'] ) ? $messages['something_wrong'] : esc_html__( 'error', 'doket-collections-wishlist-for-woocommerce' );
	}

	$response = array( 'error' => $message );
	echo wp_json_encode( $response );
	exit;
}

/**
 * Check User can update/edit/delete collection
 * 
 * Return true if user can edit collection
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.1
 */
function woo_cll_user_can_update_collection( $coll_id ) {

	$user_can = woo_cll_user_owns_collection( $coll_id );

	return apply_filters( 'woo_cll_user_can_update_collection', $user_can, $coll_id );
}

/**
 * Check product is available in collection
 * 
 * return collection item if available
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.1
 */
function woo_cll_product_available_in_collection( $coll_id, $coll_productid, $author_id = '', $return_val = false ) {
	
	global  $woo_cll_model;
	
	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;
	
	//Get User Id
	if( empty($author_id ) ) {
		$author_id = isset( $current_user->ID ) ? $current_user->ID : '';
	}
	
	$args = array(
					'author' 		=> $author_id,
					'post_type' 	=> WOO_CLL_POST_TYPE_COLLITEMS,
					'post_parent' 	=> $coll_id,
					'meta_query'	=> array(
												array( 
													'key' => $prefix.'coll_product_id', 
													'value' => $coll_productid
													)
											)
				 ); 
	
	//Get collection items
	$collection_items = $woo_cll_model->woo_cll_get_collection_items( $args );
	
	if( $return_val ) {
		if( !empty( $collection_items ) ) {
			$return_data	= true;
		} else {
			$return_data	= false;
		}
	} else {
		
		$return_data	= $collection_items;
	}
	
	return apply_filters( 'woo_cll_product_available_in_collection', $return_data, $coll_id, $coll_productid, $author_id, $return_val );
}

/**
 * Display My collections
 * 
 * Handle to display my collections
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.2
 */
function woo_cll_my_collections( $args = array() ) {
	
	global $current_user, $woo_cll_model;

	//Get meta prefix
	$prefix = WOO_CLL_META_PREFIX;
	
	//Get current user Id
	if( isset($args['user_id']) && !empty( $args['user_id'] ) ) {
		$user_id = $args['user_id'];
	} else {
		$user_id = isset( $current_user->ID ) ? $current_user->ID : '';
		$args['user_id'] = $user_id;
	}

	if( isset($args['post_status']) && $args['post_status'] === true  ) {
		$post_status = array( 'publish', 'private' );
	} elseif( !empty( $args['post_status'] ) ) {
		$post_status = $args['post_status'];
	} else {
		$post_status = array( 'publish' );
	}
	
	//Resolve the status onto the args before the merge below. wp_parse_args
	//keeps the caller value, so a boolean flag would otherwise pass straight
	//through to WP_Query instead of the statuses it stands for.
	$args['post_status'] = $post_status;
	
	// If account page then take global settings
	if( isset($args['posts_per_page']) && !empty( $args['posts_per_page'] ) ) {
		$per_page = $args['posts_per_page'];
	} else {
		$per_page	=  woo_cll_get_collection_per_page_count();
	}

	//Get fixed collection no next page
	$fixed_coll	= isset( $args['fixed_coll'] ) && $args['fixed_coll'] ? $args['fixed_coll'] : false;

	// Defaults collection argument
	$defaults	= apply_filters( 'woo_cll_my_collection_defaults', 
						array(
								'author' 		 => $user_id,
								'post_status'	 => $post_status,
								'posts_per_page' => $per_page,
								'paged'	 		 => 1,
								'fixed_coll'	 => $fixed_coll
							)
						);
	
	// merge arrays
	$args = wp_parse_args( $args, $defaults );

	$cl_guest_options = get_option( 'woo_cll_guest_options' );
	
	if ( !is_user_logged_in() ) {

		$args['author'] = '9999999999999999999999999999';

		if( $cl_guest_options == 'yes' ){
			unset($args['author']);
			$args['meta_query'] = array(
					array(
						'key' => $prefix.'cl_token',
						'value'     => woo_cll_get_list_token(),
					)
				);

		} 
	}
	
	//Get Collection of Page 1
	$collections    = $woo_cll_model->woo_cll_get_collections( $args );
	$all_coll_count = $woo_cll_model->last_found_posts;
	
	do_action( 'woo_cll_collection_listing', $collections, $user_id, $all_coll_count, $args );
}

/**
 * Check per product collection button
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.2
 */
function woo_cll_collection_btn_isenable( $product_id, $variation_id = '' ) {
	
	$return = true;
	
	// Get meta prefix
	$prefix	= WOO_CLL_META_PREFIX;
	
	// Get product meta for enable/disable button
	$enable_button	= get_post_meta( $product_id, $prefix.'hide_coll_btn', true );
	
	if( $enable_button == 'disable' ) { // check if button disable
		$return = false;
	}
	
	return apply_filters( 'woo_cll_collection_btn_isenable', $return, $product_id, $variation_id );
}

/**
 * Whether front-end collection assets should load on the current request.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_needs_frontend_assets( $post_id = 0, $post_content = '' ) {

	if ( has_shortcode( $post_content, 'woo_cll_collections' )
		|| has_shortcode( $post_content, 'woo_cll_my_collections' )
		|| has_shortcode( $post_content, 'woo_cll_featured_collections' )
		|| woo_cll_is_enable_collections( $post_id )
		|| ( get_option( 'woo_cll_enable_woo_myaccount_page' ) === 'yes' && is_account_page() )
		|| ( function_exists( 'is_product' ) && is_product() )
		|| ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() )
	) {
		return true;
	}

	return apply_filters( 'woo_cll_needs_frontend_assets', false, $post_id );
}

/**
 * Enable / Disable Collections Listing
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.3
 */
function woo_cll_is_enable_collections( $page_id = '' ) {
	
	return apply_filters( 'woo_cll_is_enable_collections', false, $page_id );
}

/**
 * Check Author is Enable Or Not
 * 
 * Handle to check author is enable / disable
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.3
 */
function woo_cll_display_author_enable() {
	
	return apply_filters( 'woo_cll_display_author_enable', true );
}

/**
 * Add to collection redirect link for non login user
 *
 * The WooCommerce account page carries the login form the shop has styled, so
 * it is used whenever the shop has one set up. A shop without that page, or
 * with it left in the trash, falls back to the WordPress login screen, which
 * comes back to the page the visitor was on.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.4
 */
function woo_cll_redirect_link_for_non_login_user() {

	$redirect_link = '';

	if( function_exists( 'wc_get_page_id' ) ) {

		//Returns -1 when the page is not set up
		$myaccount_page_id = wc_get_page_id( 'myaccount' );

		if( $myaccount_page_id > 0 && get_post_status( $myaccount_page_id ) == 'publish' ) {
			$redirect_link = get_permalink( $myaccount_page_id );
		}
	}

	if( empty( $redirect_link ) ) {
		$redirect_link = wp_login_url( get_permalink() );
	}

	return apply_filters( 'woo_cll_redirect_link_for_non_login_user', $redirect_link );
}

/**
 * Get the WC Product instance for a given product ID or post
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.7
 */
function woo_cll_wc_get_product( $the_product = false, $args = array() ) {

	$post_type = get_post_type( $the_product );

	if ( $post_type === 'product' || $post_type === 'product_variation' ) {
		return wc_get_product( $the_product, $args );
	}

	return get_post( $the_product );
}

/**
 * Helper method to get maximum columns
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.7
 */
function woo_cll_get_max_listing_columns() {

	return apply_filters( 'woo_cll_col_items_max_columns', 4 );
}



/**
 * Allowed HTML For The Admin Products Table
 *
 * Handles to return the tags allowed in the collection products table on the
 * edit collection screen: the post tags, plus the form controls the table is
 * built with, which wp_kses_post() would strip.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_admin_products_allowed_html() {

	$allowed = wp_kses_allowed_html( 'post' );

	$allowed['input']	= array( 'type' => true, 'class' => true, 'id' => true, 'name' => true, 'value' => true, 'checked' => true );
	$allowed['select']	= array( 'class' => true, 'id' => true, 'name' => true );
	$allowed['option']	= array( 'value' => true, 'selected' => true );
	$allowed['button']	= array( 'type' => true, 'class' => true, 'id' => true, 'name' => true, 'value' => true, 'disabled' => true );
	$allowed['bdi']		= array(); // wc_price() wraps the amount in <bdi>

	return $allowed;
}
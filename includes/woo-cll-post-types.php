<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Register Post Type
 *
 * Register Custom Post Type for Collections
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
function woo_cll_register_post_types() {
	
	$labels = array(
					    'name'				=> '%2$s',
					    'singular_name' 	=> '%1$s',
					    'add_new' 			=> esc_html__( 'Add New','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'add_new_item' 		=> esc_html__( 'Add New %1$s','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'edit_item' 		=> esc_html__( 'Edit %1$s','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'new_item' 			=> esc_html__( 'New %1$s','doket-collections-wishlist-for-woocommerce' ),
					    'all_items' 		=> '%2$s',
					    /* translators: %1$s: Collection label, singular */
					    'view_item' 		=> esc_html__( 'View %1$s','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'search_items' 		=> esc_html__( 'Search %1$s','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'not_found' 		=> esc_html__( 'No %1$s found','doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'not_found_in_trash'=> esc_html__( 'No %1$s found in Trash','doket-collections-wishlist-for-woocommerce' ),
					    'parent_item_colon' => '',
					    'menu_name' 		=> '%2$s',
					);
					
	foreach ( $labels as $key => $value ) {
		$labels[ $key ] = sprintf( $value, woo_cll_get_label_singular(), woo_cll_get_label_plural() );
	}
	
	$args = array(
					    'labels' 			=> $labels,
					    'public'			=> true,
						'show_ui' 			=> true, 
						'show_in_menu' 		=> WOO_CLL_MAIN_MENU_NAME, 
					    'query_var' 		=> true,
					    'capability_type' 	=> 'post',//WOO_CLL_POST_TYPE_COLL,
					    'hierarchical' 		=> false,
					    'supports' 			=> array( 'title' , 'editor', 'author', 'page-attributes' )
				    ); 
	
	//Apply Filter to modify the arguments of collection post type
	$coll_args	= apply_filters( 'woo_cll_reg_coll_post_args', $args );
	
	//Register collection post type
	register_post_type( WOO_CLL_POST_TYPE_COLL, $coll_args );
	
	$labels = array(
					    /* translators: %1$s: Collection label, singular */
					    'name'				=> esc_html__( '%1$s Items', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'singular_name' 	=> esc_html__( '%1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    'add_new' 			=> esc_html__( 'Add New', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'add_new_item' 		=> esc_html__( 'Add New %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'edit_item' 		=> esc_html__( 'Edit %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'new_item' 			=> esc_html__( 'New %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'all_items' 		=> esc_html__( 'All %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'view_item' 		=> esc_html__( 'View %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'search_items' 		=> esc_html__( 'Search %1$s Item', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'not_found' 		=> esc_html__( 'No %1$s Items found', 'doket-collections-wishlist-for-woocommerce' ),
					    /* translators: %1$s: Collection label, singular */
					    'not_found_in_trash'=> esc_html__( 'No %1$s Items found in Trash', 'doket-collections-wishlist-for-woocommerce' ),
					    'parent_item_colon' => '',
					    /* translators: %1$s: Collection label, singular */
					    'menu_name' 		=> esc_html__( '%1$s Items', 'doket-collections-wishlist-for-woocommerce' ),
					);
	
	foreach ( $labels as $key => $value ) {
		$labels[ $key ] = sprintf( $value, woo_cll_get_label_singular(), woo_cll_get_label_plural() );
	}
	
	$args	= array(
					'labels'			=> $labels,
					'query_var'			=> false,
					'rewrite'			=> array( 'slug' => 'woocollitems' ), //URL part kept from the old post type name
					'capability_type'	=> 'post',
					'hierarchical'		=> false,
					'supports'			=> array( 'title' )
				);
	
	//Apply Filter to modify the arguments of collection item post type
	$collitem_args = apply_filters( 'woo_cll_reg_collitem_post_args', $args );
	
	//Register collection item post type
	register_post_type( WOO_CLL_POST_TYPE_COLLITEMS, $collitem_args );
}

//creating custom post type
add_action( 'init', 'woo_cll_register_post_types' );
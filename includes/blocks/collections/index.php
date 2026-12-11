<?php
if ( ! defined( 'ABSPATH' ) ) exit;
/**
 * Enqueue the block's assets for the editor.
 *
 */
function woo_cll_blocks_editor_assets()
{
	// Enqueue block editor scripts
	wp_register_script(
		'woo-cll-blocks-js',
		WOO_CLL_BLOCK_URL . 'collections/block.js',
		array('wp-blocks', 'wp-components', 'wp-element', 'wp-i18n', 'wp-editor'),
		filemtime(WOO_CLL_BLOCK_DIR . 'collections/block.js'),
		false
	);

	wp_set_script_translations(
		'woo-cll-blocks-js',
		'doket-collections-wishlist-for-woocommerce',
		WOO_CLL_DIR . '/languages'
	);

}
add_action('enqueue_block_editor_assets', 'woo_cll_blocks_editor_assets');

// action to include css and js if the shortcode added via  blocks
add_action('enqueue_block_editor_assets', 'woo_cll_blocks_editor_front_assets');
add_action('enqueue_block_assets', 'woo_cll_blocks_editor_front_assets');

/**
 * Enqueue the  assets for the blocks editor and front pages.
 *
 */
function woo_cll_blocks_editor_front_assets(){
	
	$woo_cll_scripts = new Woo_Cll_Scripts();

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-collection-listing', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-collection-listing' ); // Enqueue Collection Listing style

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-item-listing', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-item-listing' ); // Enqueue Item listing style

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-collection-edit', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-collection-edit' ); // Enqueue collection edit style

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-email-share', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-email-share' ); // Enqueue email share style

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-social-share', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-social-share' ); // Enqueue social share buttons style

	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-featured-collections', '', array(), WOO_CLL_LIB_VER );
	
	wp_enqueue_style( 'woo-cll-featured-collections' ); // Enqueue featured collection listing style
	
	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-popup', '', array(), WOO_CLL_LIB_VER );
	$woo_cll_scripts->woo_cll_wp_register_style( 'font-awesome.min', 'font-awesome/css/', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-popup' );
	wp_enqueue_style( 'woo-cll-font-awesome' );
	
	$woo_cll_scripts->woo_cll_wp_register_style( 'woo-cll-coll-dropdown', '', array(), WOO_CLL_LIB_VER );
	wp_enqueue_style( 'woo-cll-coll-dropdown' );
	
}

/**
* Handle Woocommerce - Social Login Block Registering
*
*/
function woo_cll_collections_block() {

	if ( function_exists( 'register_block_type' ) ) {
		
		$args = array(
		
			'editor_script'   => 'woo-cll-blocks-js' ,
			'attributes'      => array(
	            'woo_cll_shortcodes' => array(
	                'type'      => 'string',
	                'items'   => array(
						'type' => 'string',
					)
	            ),
	            'woo_cll_add_to_collection_id' => array(
	                'type'      => 'string',
	                'default'   => '',
	            ),
	            'woo_cll_add_to_collection_text'    => array(
	                'type'      => 'string',
	                'default'   => esc_html__('Add to Collection', 'doket-collections-wishlist-for-woocommerce'),
	            ),
	            'woo_cll_add_to_collection_type' => array(
	                'type'      => 'string',
	                'items'   => array(
						'type' => 'string',
					)
	            ),
	            'cl_add_to_collection_link_icon' => array(
	                'type'      => 'array',
	                'items'   => array(
						'type' => 'string',
					)
				),
				
				/* Featured collection */
				'woo_cll_featured_colls_title' => array(
					'type'      => 'string',
	                'default'   => esc_html__('Featured Collections', 'doket-collections-wishlist-for-woocommerce'),
				),
				'woo_cll_no_of_coll'    => array(
	                'type'      => 'string',
	                'default'   => esc_html__('10', 'doket-collections-wishlist-for-woocommerce'),
				),

				/* My Collections */
				'woo_cll_my_colls_title' => array(
					'type'      => 'string',
	                'default'   => esc_html__('My Collections', 'doket-collections-wishlist-for-woocommerce'),
				),
				'woo_cll_show_all_colls_count' => array(
					'type' => 'boolean',
					'default' => true,
				),
				'woo_cll_show_all_colls_link' => array(
					'type' => 'boolean',
					'default' => true,
				),
        	),
			'render_callback' => 'woo_cll_render_collections_block',
		);
    
		// register woocommerce social login custom block
		register_block_type( 'wpweb/woo-collections-block', $args );
	}
    
}
add_action( 'init', 'woo_cll_collections_block' );

function woo_cll_render_collections_block( $attributes ){
	$content ='';
	/* Add to Collection */
	$woo_cll_shortcodes = new Woo_Cll_Shortcodes;
	if ( isset($attributes["woo_cll_shortcodes"]) && $attributes["woo_cll_shortcodes"] == "woo_cll_add_to_collection" ) {
		if(empty($attributes['woo_cll_add_to_collection_id'])){
			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= esc_html__( 'Please enter product id.', 'doket-collections-wishlist-for-woocommerce' );
			$content .= '</p></div>';
			return $content;
		}
		
		if(!empty($attributes['cl_add_to_collection_link_icon']) && is_array($attributes['cl_add_to_collection_link_icon'])){
			$attributes['cl_add_to_collection_link_icon'] = implode(' ', $attributes['cl_add_to_collection_link_icon']);
		}
		$attrib = array(
				'id' => (empty($attributes['woo_cll_add_to_collection_id']))? "": $attributes['woo_cll_add_to_collection_id'],
				'text' => $attributes['woo_cll_add_to_collection_text'],
				'icon' => (empty($attributes['cl_add_to_collection_link_icon']))? '': $attributes['cl_add_to_collection_link_icon'],
				'type' => (empty($attributes['woo_cll_add_to_collection_type']))? 'default': $attributes['woo_cll_add_to_collection_type'],
			);
		return $woo_cll_shortcodes->woo_cll_add_to_collection_button_shortcode($attrib, '');
	}

	/* Featured Collections */
	if(isset($attributes["woo_cll_shortcodes"]) && $attributes['woo_cll_shortcodes'] == "woo_cll_featured_collections"){
		$attrib = array(
			'fcolls_title' => $attributes['woo_cll_featured_colls_title'],
			'no_of_colls' => (empty($attributes['woo_cll_no_of_coll']))? 10: $attributes['woo_cll_no_of_coll'],
		);
		return $woo_cll_shortcodes->woo_cll_featured_coll_lists($attrib, '');
	}

	/* My Collections */
	if(isset($attributes["woo_cll_shortcodes"]) && $attributes['woo_cll_shortcodes'] == "woo_cll_my_collections"){
		$attrib = array(
			'collection_title'	=> $attributes['woo_cll_my_colls_title'],
			'show_count'		=> (empty($attributes['woo_cll_show_all_colls_count']))? false: $attributes['woo_cll_show_all_colls_count'],
			'enable_see_all'	=> (empty($attributes['woo_cll_show_all_colls_link']))? false: $attributes['woo_cll_show_all_colls_link'],
			'user_id'			=> '',			
		);
		return $woo_cll_shortcodes->woo_cll_my_collections_shortcode($attrib, '');
	}

	/* Collections */
	if(isset($attributes["woo_cll_shortcodes"]) && ( $attributes["woo_cll_shortcodes"] == "" ||  $attributes['woo_cll_shortcodes'] == "woo_cll_collections" || empty( $attributes["woo_cll_shortcodes"] ) ) ){
		$attrib = array();
		return $woo_cll_shortcodes->woo_cll_collection_shortcode($attrib, '');
	}

}
<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Admin Class
 *
 * Handles generic Admin functionality.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

class Woo_Cll_Admin {
	
	public $model, $prefix, $clmeta, $scripts;
	
	public function __construct(){
		
		global $woo_cll_model, $woo_cll_admin_meta, $woo_cll_scripts;

		$this->model 	= $woo_cll_model;
		$this->clmeta 	= $woo_cll_admin_meta;
		$this->scripts 	= $woo_cll_scripts;
		
		//Get meta prefix
		$this->prefix = WOO_CLL_META_PREFIX;

	}

	/**
	 * When user registers and has guest lists, remove token meta key so their lists are saved indefinately
	 *
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_new_user_registration( $user_id ) {

		//Get meta prefix
		$prefix = WOO_CLL_META_PREFIX;

		// get user's token if present
		$lists 	= woo_cll_get_guest_lists( woo_cll_get_list_token() );
	
		// attribute posts to new author
		if ( $lists ) {

			// loop throgh each list and assign the new user ID to their list
			foreach ( $lists as $key => $list ) {

				//Get Collection id
				$list_id	= isset( $list['ID'] ) ? $list['ID'] : '';

				$args = array(
					'ID'          => $list_id,
					'post_author' => $user_id
				);
				wp_update_post( $args );

				// Update author in collection item post type
				$this->model->woo_cll_update_author_in_coll_items($list_id, $user_id);

				// delete token one each list
				delete_post_meta( $list_id, $prefix.'cl_token', woo_cll_get_list_token() );
			}
			
			// remove cookie
			wc_setcookie( 'woo_cll_token', '', time()-3600, is_ssl(), true );
		}
	}

	/**
	 * Custom column
	 *
	 * Handles the custom columns to collections listing page
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_manage_custom_columns( $column_name, $post_id ) {
		
		global $wpdb, $post, $current_user;
		
		//get prefix
		$prefix		= WOO_CLL_META_PREFIX;
		
		//get user ID
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';
		
		switch( $column_name ) {

				case 'products' :
									$countargs = array(
														'author' 			=> $post->post_author,
														'post_parent' 		=> $post_id,
														'getcount'			=> 1,
													); 
									
									$total_items = $this->model->woo_cll_get_collection_items($countargs);
									echo esc_html( $total_items );
									echo '<div id="inline_' . esc_attr( $post->ID ) . '_coll_downloads" class="hidden">' . esc_html( $total_items ) . '</div>';
									break;
				case 'total' :
									//the total comes back from wc_price() as markup, so it is escaped as post content and not as text
									$total_price = $this->model->woo_cll_collection_products_total_price($post_id);
									echo wp_kses_post( $total_price );					
									echo '<div id="inline_' . esc_attr( $post->ID ) . '_items_total" class="hidden">' . wp_kses_post( $total_price ) . '</div>';
									break;
									
				case 'featured' :
									// get Featured collection custom field
									$is_featured = get_post_meta( $post->ID, $prefix . 'featured_coll', true );
						            echo "<input type='checkbox'  id='woocl_featuredbtn_" . esc_attr( $post_id ) . "' class='woocl_featuredbtn'" . checked( $is_featured, 'yes', false ) . "/>";
									break;
									
			}
	}
	
	/**
	 * Add New Column to collections listing page
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	function woo_cll_add_new_collections_columns( $new_columns ) {
 		
 		unset( $new_columns['author'] );
 		unset( $new_columns['title'] );
 		unset( $new_columns['date'] );

		$new_columns['title'] 		= esc_html__( 'Title', 'doket-collections-wishlist-for-woocommerce' );
		$new_columns['products'] 	= esc_html__( 'Products', 'doket-collections-wishlist-for-woocommerce' );
		$new_columns['featured'] 	= esc_html__( 'Featured?', 'doket-collections-wishlist-for-woocommerce' );
				
		$new_columns['author'] 		= esc_html__( 'Author', 'doket-collections-wishlist-for-woocommerce' );
 		$new_columns['total'] 		= esc_html__( 'Total', 'doket-collections-wishlist-for-woocommerce' );
 		$new_columns['date'] 		= esc_html__( 'Date', 'doket-collections-wishlist-for-woocommerce' );
 		
		return apply_filters('woo_cll_add_new_collections_columns',$new_columns);
	}
	
	/**
	 * Add New Action For Create Preview
	 * 
	 * Handles to add new action for
	 * Create Preview link of that collection
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_preview_action_new_link_add( $actions, $post ) {
		
		//check current user can have administrator rights
		//post type is collections post type
		if ( ! current_user_can( 'manage_options' ) || $post->post_type != WOO_CLL_POST_TYPE_COLL ) 
			return $actions;
		
		//Get collection items URL
		$collection_items_url	= $this->model->woo_cll_get_collection_item_page_url( $post->ID );
		
		$actions['view'] = '<a href="' . esc_url($collection_items_url) . '" title="' 
									/* translators: %s: Collection label, singular */
									. sprintf( esc_html__( 'Make a preview for this %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() )
									. '" rel="permalink">' .  esc_html__( 'View', 'doket-collections-wishlist-for-woocommerce' ) . '</a>';
		
		// return all actions
		return $actions ;
	}

	/**
	 * Pop Up On Editor
	 * 
	 * Includes the pop up on the WordPress editor
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_shortcode_popup_markup() {

		global $post;

		$coll_post_type	= WOO_CLL_POST_TYPE_COLL;

		include_once( WOO_CLL_ADMIN . '/forms/woo-cll-admin-popup.php' );

		if( isset( $post->post_type ) && $post->post_type == $coll_post_type ) {

			include_once( WOO_CLL_ADMIN . '/forms/woo-cll-admin-add-product-popup.php' );
		}
	}

	/**
	 * Add Email Class
	 * 
	 * Handle to add email class
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_email_classes( $email_classes ) {

		//Include Collection share email class file
		require_once ( WOO_CLL_ADMIN . '/class-woo-cll-email-collection-share.php' );
		$email_classes['Woo_Cll_Email_Collection_Share'] = new Woo_Cll_Email_Collection_Share();
		
		return $email_classes;
	}
	
	/**
	 * Delete Collection Items
	 * 
	 * Handles to Delete Collection Items When Perticular Collection deleted OR
	 * delete product from Collection  when product deleted from the woocommerce
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_delete_all_collection_product( $post_id = '' ){
		
		global $woo_cll_model;
		
		$prefix	= WOO_CLL_META_PREFIX;
		
		if( !empty( $post_id ) ) { // check if collection id is not empty
			
			$post_type = get_post_type( $post_id ); // get	post type from collection id
			
			// Delete Collection Items When Perticular Collection deleted
			if( $post_type == WOO_CLL_POST_TYPE_COLL ){ // check if post type is Collection's post type
				
				//argument for get collection item based on collection id
				$args = array(
								'post_status'	=> 'any',
								'post_parent'	=> $post_id,
				 			 );
				
				//Get collection item
				$posts	= $woo_cll_model->woo_cll_get_collection_items( $args );
				
				if( !empty( $posts ) ){ // check if get any post
					
					foreach ( $posts as $post ) {
						
						// delete all collection items
						wp_delete_post( $post['ID'], true );
					}
				}
			}
			
			// Delete Product from Collection item when product is deleted from woocommerce
			if( in_array( $post_type, array( WOO_CLL_PRODUCT_POSTTYPE, 'product_variation' ), true ) ){ // check if post type is woocommerce product's or variation's post type

				//argument for get collection item based on product id
				//every status, including trash: a product is usually trashed (which trashes its items) before it is deleted permanently
				$args = array(
								'post_status'	=> array_keys( get_post_stati() ),
								'meta_query'	=> array(
															 array(
																	'key' 	=> $prefix.'coll_product_id',
																	'value' => $post_id
															 )
														)
							 );
				
				//Get collection item
				$posts	= $woo_cll_model->woo_cll_get_collection_items( $args );
				
				if( !empty( $posts ) ){ // check if get any post
					
					foreach ( $posts as $post ) {
						
						// delete all collection items
						wp_delete_post( $post['ID'], true );
					}
				}
			}
		}
	}
	
	/**
	 * Trash Collection Item
	 * 
	 * Handle to trash collection item
	 * when product move in trash
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_trash_collection_item( $product_id = '' ) {
		
		global $woo_cll_model;
		
		$prefix	= WOO_CLL_META_PREFIX;
		
		if( !empty( $product_id ) ) { // check if product id is not empty
			
			// get post type from product id
			$post_type	= get_post_type( $product_id );
			
			// check if post type is woocommerce product's post type
			if( in_array( $post_type, array( WOO_CLL_PRODUCT_POSTTYPE, 'product_variation' ), true ) ) {

				//argument for get collection item based on product id ('any' covers every status except trash)
				$args = array(
								'post_status'	=> 'any',
								'meta_query'	=> array(
															 array(
																	'key' 	=> $prefix.'coll_product_id',
																	'value' => $product_id
															 )
														)
							 );

				//Get collection item
				$posts	= $woo_cll_model->woo_cll_get_collection_items( $args );

				if( !empty( $posts ) ){ // check if get any post

					foreach ( $posts as $post ) {

						// move collection items to trash
						wp_trash_post( $post['ID'] );
					}
				}
			}
		}
	}
	
	/**
	 * Untrash Collection Item
	 * 
	 * Handle to untrash collection item
	 * when product is restore
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_untrash_collection_item( $product_id = '' ) {
		
		global $woo_cll_model;
		
		$prefix	= WOO_CLL_META_PREFIX;
		
		if( !empty( $product_id ) ) { // check if product id is not empty
			
			// get post type from product id
			$post_type = get_post_type( $product_id );
			
			// check if post type is woocommerce product's post type
			if( in_array( $post_type, array( WOO_CLL_PRODUCT_POSTTYPE, 'product_variation' ), true ) ) {

				//argument for get trashed collection item based on product id
				$args = array(
								'post_status'	=> 'trash',
								'meta_query'	=> array(
															 array(
																	'key' 	=> $prefix.'coll_product_id',
																	'value' => $product_id
															 )
														)
							 );

				//Get collection item
				$posts	= $woo_cll_model->woo_cll_get_collection_items( $args );

				if( !empty( $posts ) ){ // check if get any post

					foreach ( $posts as $post ) {

						// restore collection items from trash
						wp_untrash_post( $post['ID'] );
					}
				}
			}
		}
	}

	/**
	 * Untrash Collection Item Status
	 *
	 * Since WordPress 5.6 a restored post becomes a draft. Give collection
	 * items their status from before the trash, so they show in the collection again.
	 *
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_untrash_collection_item_status( $new_status, $post_id, $previous_status ) {

		if( WOO_CLL_POST_TYPE_COLLITEMS === get_post_type( $post_id ) && ! empty( $previous_status ) ) {
			return $previous_status;
		}

		return $new_status;
	}

	/**
	 * Collection featured / unfeatured update
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	function woo_cll_featured_ajax() {

 		$prefix = WOO_CLL_META_PREFIX;

		if ( ! current_user_can( 'edit_others_posts' ) ) {
			wp_die( -1 );
		}

		check_ajax_referer( 'woo_cll_featured', 'nonce' );

		if( isset( $_POST['post_id'],  $_POST['woo_cll_featured'] ) && !empty( $_POST['post_id'] ) ) {

			$post_id  = absint( $_POST['post_id'] );
			$featured = ( 'yes' === sanitize_key( wp_unslash( $_POST['woo_cll_featured'] ) ) ) ? 'yes' : '';

			if ( WOO_CLL_POST_TYPE_COLL !== get_post_type( $post_id ) ) {
				wp_die( -1 );
			}

			update_post_meta( $post_id, $prefix.'featured_coll', $featured );
			echo esc_html( $featured );
			exit;
		}
	}

	/**
	 * Rewrite Collection Parameter
	 * 
	 * Handle to rewrite collection parameter when cllection setting has been changed
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_woocommerce_settings_saved() {

		global $current_tab, $woo_cll_query;

		if( $current_tab == 'collection' ) {

			//add endpoints to query vars
			//Need to call before flush rewrite rules
			$woo_cll_query->woo_cll_init_query_vars();
			$woo_cll_query->woo_cll_add_endpoints();
		}
	}

	/**
	 * Reset Guest User
	 * 
	 * Handle to reset guest user
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_restore_guest_author( $postid, $post ) {

		$prefix	= WOO_CLL_META_PREFIX;

		//nonce of the edit screen or of quick edit, WordPress verifies them before the post is saved and they are verified again here before the form is read
		$valid_nonce = ( isset( $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'update-post_' . $postid ) )
			|| ( isset( $_POST['_inline_edit'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_inline_edit'] ) ), 'inlineeditnonce' ) );

		if ( ! $valid_nonce ) {
			return $postid;
		}

		$post_type_object = get_post_type_object( $post->post_type );

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )	// Check Autosave
			|| ( ! isset( $_POST['post_ID'] ) || $postid != absint( $_POST['post_ID'] ) )
			|| ( ! current_user_can( $post_type_object->cap->edit_post, $postid ) )
			|| ( $post->post_type != WOO_CLL_POST_TYPE_COLL ) )  {
			return $postid;
		}

		//if set collection tocken
		$coll_list_token = get_post_meta( $postid, $prefix.'cl_token', true );

		if( !empty( $coll_list_token ) ) { // if access token is not empty

			$user_id = 0;
			$this->woo_cll_update_collection_author( $postid, $user_id );
		}
	}

	/**
	 * Update Author In Collection
	 * 
	 * Handle to update author in collection
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_update_collection_author( $post_id, $user_id ) {

		global $wpdb;

		$wpdb->update( $wpdb->posts, array( 'post_author' => $user_id ), array( 'ID' => $post_id ) );
	}

	/**
	 * Save product meta
	 * 
	 * Save product meta for hide,
	 * collection button in product
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.3
	 */
	public function woo_cll_save_product_meta_settings( $post_id, $post ) {
		
		$prefix	= WOO_CLL_META_PREFIX;

		//WooCommerce verifies this nonce before the hook runs, it is verified again here before the form is read
		if ( ! isset( $_POST['woocommerce_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woocommerce_meta_nonce'] ) ), 'woocommerce_save_data' ) ) {
			return;
		}

		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if( isset( $_POST[$this->prefix.'hide_coll_btn'] ) && 'yes' === sanitize_key( wp_unslash( $_POST[$this->prefix.'hide_coll_btn'] ) ) ) {
			update_post_meta( $post_id, $prefix . 'hide_coll_btn', 'yes' );
		} else {
			update_post_meta( $post_id, $prefix . 'hide_coll_btn', '' );
		}

		//Get button text and update
		$add_to_collection_btn_text = isset( $_POST[$this->prefix.'add_to_collection_btn_text'] ) ? sanitize_text_field( wp_unslash( $_POST[$this->prefix.'add_to_collection_btn_text'] ) ) : '';
		update_post_meta( $post_id, $this->prefix .'add_to_collection_btn_text', $add_to_collection_btn_text );

		//Get button type and update
		$add_to_collection_btn_type = ! empty( $_POST[$this->prefix.'add_to_collection_btn_type'] ) ? sanitize_text_field( wp_unslash( $_POST[$this->prefix.'add_to_collection_btn_type'] ) ) : '';
		if ( ! in_array( $add_to_collection_btn_type, array( '', 'default', 'button', 'link' ), true ) ) {
			$add_to_collection_btn_type = '';
		}
		update_post_meta( $post_id, $this->prefix .'add_to_collection_btn_type', $add_to_collection_btn_type );

		//Get button icon and update
		$add_to_collection_link_icon = ! empty( $_POST[$this->prefix.'add_to_collection_link_icon'] ) ? sanitize_text_field( wp_unslash( $_POST[$this->prefix.'add_to_collection_link_icon'] ) ) : '';
		update_post_meta( $post_id, $this->prefix .'add_to_collection_link_icon', $add_to_collection_link_icon );

	}
	
	/**
	 * Filter main variable product
	 * 
	 * Handles to remove Parent Variation Product
	 * from Woocommerce Search form result
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_json_search_found_products( $found_products ) {

		//WooCommerce verifies this nonce before the search, it is verified again here before the request is read
		if( ! isset( $_GET['security'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['security'] ) ), 'search-products' ) ) {
			return $found_products;
		}

		// If $_GET is set to 'woo-cll-admin-pro-search' and $found_products is not empty
		if( isset( $_GET['exclude'] ) && sanitize_key( wp_unslash( $_GET['exclude'] ) ) == 'woo-cll-admin-pro-search' && !empty( $found_products ) ) {
			
			foreach( $found_products as $product_id => $product_name ) { // foreach loop on result product
				
				$product = wc_get_product( $product_id ); // Get product details
				if( $product->has_child() ) { // If the product has child variation products
					
					unset( $found_products[$product_id] ); // Unset the product_id
				}
			}
		}
				
		return $found_products;
	}

	/**
	 * Collections sorting link.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.1
	 */
	public function woo_cll_collection_sorting_link( $views ) {
		global $post_type, $wp_query;

		if ( ! current_user_can( 'edit_others_pages' ) ) {
			return $views;
		}

		$class            = ( isset( $wp_query->query['orderby'] ) && $wp_query->query['orderby'] == 'menu_order title' ) ? 'current' : '';
		$query_string     = remove_query_arg(array( 'orderby', 'order' ));
		$query_string     = add_query_arg( 'orderby', urlencode('menu_order title'), $query_string );
		$query_string     = add_query_arg( 'order', urlencode('ASC'), $query_string );
		/* translators: %s: Collection label, plural */
		$views['byorder'] = '<a href="' . esc_url( $query_string ) . '" class="' . esc_attr( $class ) . '">' . sprintf( esc_html__( 'Sort %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ) . '</a>';

		return $views;
	}

	/**
	 * Ajax request handling for collection ordering.
	 *
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.1
	 */
	public static function woo_cll_collection_ordering() {
		global $wpdb;

		$post_type	= WOO_CLL_POST_TYPE_COLL;

		if ( ! isset( $_POST['woo_cll_ordering_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woo_cll_ordering_nonce'] ) ), 'woo_cll_collection_ordering' ) ) {
			wp_send_json( false );
		}

		// check permissions again and make sure we have what we need
		if ( ! current_user_can('edit_posts') || empty( $_POST['id'] ) || ( ! isset( $_POST['previd'] ) && ! isset( $_POST['nextid'] ) ) ) {
			wp_die( -1 );
		}

		$post_id = absint( $_POST['id'] );

		// real post?
		if ( ! $post_id || ! $post = get_post( $post_id ) ) {
			wp_die( -1 );
		}

		$previd  = isset( $_POST['previd'] ) ? absint( $_POST['previd'] ) : false;
		$nextid  = isset( $_POST['nextid'] ) ? absint( $_POST['nextid'] ) : false;
		$new_pos = array(); // store new positions for ajax

		$siblings = $wpdb->get_results( $wpdb->prepare( "
			SELECT ID, menu_order FROM {$wpdb->posts} AS posts
			WHERE 	posts.post_type 	= %s
			AND 	posts.post_status 	IN ( 'publish', 'pending', 'draft', 'future', 'private' )
			AND 	posts.ID			NOT IN (%d)
			ORDER BY posts.menu_order ASC, posts.ID DESC
		", $post_type, $post->ID ) );

		$menu_order = 0;

		foreach ( $siblings as $sibling ) {

			// if this is the post that comes after our repositioned post, set our repositioned post position and increment menu order
			if ( $nextid == $sibling->ID ) {
				$wpdb->update(
					$wpdb->posts,
					array(
						'menu_order' => $menu_order
					),
					array( 'ID' => $post->ID ),
					array( '%d' ),
					array( '%d' )
				);
				$new_pos[ $post->ID ] = $menu_order;
				$menu_order++;
			}

			// if repositioned post has been set, and new items are already in the right order, we can stop
			if ( isset( $new_pos[ $post->ID ] ) && $sibling->menu_order >= $menu_order ) {
				break;
			}

			// set the menu order of the current sibling and increment the menu order
			$wpdb->update(
				$wpdb->posts,
				array(
					'menu_order' => $menu_order
				),
				array( 'ID' => $sibling->ID ),
				array( '%d' ),
				array( '%d' )
			);
			$new_pos[ $sibling->ID ] = $menu_order;
			$menu_order++;

			if ( ! $nextid && $previd == $sibling->ID ) {
				$wpdb->update(
					$wpdb->posts,
					array(
						'menu_order' => $menu_order
					),
					array( 'ID' => $post->ID ),
					array( '%d' ),
					array( '%d' )
				);
				$new_pos[$post->ID] = $menu_order;
				$menu_order++;
			}

		}

		do_action( 'woo_cll_after_collection_ordering' );

		wp_send_json( $new_pos );
	}


	/**
	 * Handles to add plugin settings in Woocommerce -> Settings
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	function woo_cll_collection_admin_settings_tab( $settings ) {
	
	    // Add settings in array
	    $settings[] = require_once( WOO_CLL_ADMIN . '/class-woo-cll-admin-settings-tabs.php' );
	
	    return $settings; // Return
	}

	/**
	 * Custom column
	 *
	 * Handles the custom columns to Product listing page
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	public function woo_cll_manage_custom_product_columns( $column_name, $post_id ) {

		switch( $column_name ) {
			case 'coll_count' :
				echo esc_html( woo_cll_count_product_collections( $post_id ) );
				break;
		}
	}

	/**
	 * Add New Column to Product/Users listing page
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	function woo_cll_add_new_collection_counts_columns( $new_columns ) {
 		/* translators: %s: Collection label, singular */
 		$new_columns['coll_count'] = sprintf( esc_html__( '%s Count', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
		return $new_columns;
	}

	/**
	 * Custom column
	 *
	 * Handles the custom columns to Users listing page
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	public function woo_cll_manage_custom_users_columns( $value, $column_name, $user_id ) {
		if( $column_name == 'coll_count' ) {
			return woo_cll_count_user_collections( $user_id, WOO_CLL_POST_TYPE_COLL );
		}
		return $value;
	}

	/**
	 * Adding Hooks
	 * 
	 * Adding proper hooks for the admin post list.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function add_hooks() {

		//add action for guest user collection update
		add_action( 'user_register', array( $this, 'woo_cll_new_user_registration' ), 10, 1 );
		add_action( 'wpmu_new_user', array( $this, 'woo_cll_new_user_registration' ), 10, 1 );

		//add new field to post listing page
		add_action('manage_'.WOO_CLL_POST_TYPE_COLL.'_posts_custom_column', array($this,'woo_cll_manage_custom_columns'), 10, 2);
		add_filter('manage_edit-'.WOO_CLL_POST_TYPE_COLL.'_columns', array($this,'woo_cll_add_new_collections_columns'));

		//add filter to add new action "view preview" on admin Collections page
		add_filter( 'post_row_actions', array( $this , 'woo_cll_preview_action_new_link_add' ), 10, 2 );

		//Rewrite urls when settings has been changed
		// this action called after settings saved in database
		add_action( 'woocommerce_update_options', array( $this, 'woo_cll_woocommerce_settings_saved' ), 100 );

		// mark up for popup
		add_action( 'admin_footer-post.php', array( $this,'woo_cll_shortcode_popup_markup' ) );
		add_action( 'admin_footer-post-new.php', array( $this,'woo_cll_shortcode_popup_markup' ) );

		//add action for email templates classes for woo collection
		add_filter( 'woocommerce_email_classes', array( $this, 'woo_cll_add_email_classes' ) );

		// delete collection item when delete collection or delete product
		add_action('before_delete_post', array( $this, 'woo_cll_delete_all_collection_product' ) );

		// trash / restore collection items when product is trashed / restored
		add_action( 'trashed_post', array( $this, 'woo_cll_trash_collection_item' ) );
		add_action( 'untrashed_post', array( $this, 'woo_cll_untrash_collection_item' ) );
		add_filter( 'wp_untrash_post_status', array( $this, 'woo_cll_untrash_collection_item_status' ), 10, 3 );

		//add action for update featured collection
		add_action( 'wp_ajax_woo_cll_featured', array( $this, 'woo_cll_featured_ajax' ) );
		add_action( 'wp_ajax_woo_cll_create_featured_collection', array( $this, 'woo_cll_featured_ajax' ) );

		
		add_action( 'save_post', array( $this, 'woo_cll_restore_guest_author' ), 10, 2 );
		

		// Add filter to remove parent variation product from search result
		add_filter( 'woocommerce_json_search_found_products', array( $this, 'woo_cll_json_search_found_products' ) );

		//Action to add sorting link on collections
		add_filter( 'views_edit-'.WOO_CLL_POST_TYPE_COLL, array( $this, 'woo_cll_collection_sorting_link' ) );

		//Action to call ajax for ordering collections
		add_action( 'wp_ajax_woo_cll_collection_ordering', array( $this, 'woo_cll_collection_ordering' ) );

		//Action to call ajax for ordering collection items

        // add metabox in products
        add_action( 'woocommerce_product_write_panel_tabs', array( $this->clmeta, 'woo_cll_product_write_panel_tab' ) );

        add_action( 'woocommerce_product_data_panels', array( $this->clmeta, 'woo_cll_product_write_panel' ) );

		// Save product meta in collection tab
		add_action( 'woocommerce_process_product_meta', array( $this, 'woo_cll_save_product_meta_settings' ), 10, 2 );

		// Add filter for adding plugin settings
		add_filter( 'woocommerce_get_settings_pages', array( $this, 'woo_cll_collection_admin_settings_tab' ) );


		//add new field to product listing page
		add_action( 'manage_product_posts_custom_column', array( $this, 'woo_cll_manage_custom_product_columns' ), 10, 2);
		add_filter( 'manage_edit-product_columns', array( $this, 'woo_cll_add_new_collection_counts_columns' ) );

		//add new field to users listing page
		add_action( 'manage_users_custom_column', array( $this, 'woo_cll_manage_custom_users_columns' ), 10, 3 );
		add_filter( 'manage_users_columns', array( $this, 'woo_cll_add_new_collection_counts_columns' ) );

		
	}
}
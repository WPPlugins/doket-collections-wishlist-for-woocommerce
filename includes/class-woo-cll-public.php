<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Public Collection Pages Class
 * 
 * Handles all the different features and functions
 * for the front end pages.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
class Woo_Cll_Public	{

	public $model;

	public function __construct() {

		global $woo_cll_model;
		$this->model	= $woo_cll_model;
	}

	/**
	 * Add to Collection Button
	 * 
	 * Add to Collection Button after add to cart button on product page and shop pages
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_to_collection_button() {
		
		//Add to collection on archives and single product page
		woo_cll_add_to_collection_button();
	}
	/**
	 * Add to Collection Button
	 * 
	 * Add to Collection Button after add to cart button on product page and shop pages
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.8
	 */
	public function woo_cll_add_col_btn_to_product_summary() {

		global $product;
	
		if ( !$product->is_purchasable() && !$product->is_type( 'external' ) ) {//check if product not purchasable
			
			//Add to collection on single product page when product not purchable
			woo_cll_add_to_collection_button();
		}
	}
	
	/**
	 * Add to Collection Button
	 * 
	 * Add to Collection Button after add to cart button on product page and shop pages
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.8
	 */
	public function woo_cll_add_to_collection_button_html( $availability_html, $product ) {

		// initlize collection button blank 
		$collection_btn_html = '';
		
		// Check product is not variable && product is purchasable or is in stock
		if( !$product->is_type( 'variation' ) && (!$product->is_purchasable() || !$product->is_in_stock()) ) {
			
			ob_start();
			
			//Add to collection on single product page when out of stack
			woo_cll_add_to_collection_button();
			
			// collection button HTML
			$collection_btn_html	= ob_get_clean();
		}
		
		return $availability_html . $collection_btn_html;
	}

	/**
	 * Create Add To Collection & Item details Popup Wrapper
	 * 
	 * Handle to create add to collection & Item details popup Wrapper
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_create_collection_popups_wrapper() {

		global $post;

		$post_content	= !empty( $post->post_content ) ? $post->post_content : ''; 
		// add to collection / item details popup wrapper
		do_action( 'woo_cll_add_to_collection_popup' );
	}

	/**
	 * AJAX Call for show dropbox
	 * 
	 * Handles AJAX Call to  show add to collection data in popup
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_show_add_to_collection_content() {

		check_ajax_referer( 'woo_cll_show_add_to_collection_content', 'security' );

		global $current_user;

		//Initilize content
		$content = '';

		//User Id
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

		//Get product ID
		$product_id	= isset( $_POST['coll_productid'] ) ? absint( $_POST['coll_productid'] ) : 0;

		//Get Variation ID
		$variation_id	= isset( $_POST['coll_variationid'] ) ? absint( $_POST['coll_variationid'] ) : 0;

		//asign ID for get product detail
		$argid		= !empty( $variation_id ) ? $variation_id : $product_id;

		//Get product data
		$_product   = woo_cll_wc_get_product( $argid );
		
		ob_start();
		
		do_action( 'woo_cll_add_to_collection_popup_container', $_product, $user_ID  );
		
		$content .= ob_get_clean();
		
		//Responce array for collenction insert or update
		$response['success'] = esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
		$response['html'] 	 = $content;
		
		echo wp_json_encode( $response );
		
		//Must write exit to return proper result in ajax
		exit;
	}
	
	/**
	 * AJAX Call for Add Product to Collection
	 * 
	 * Handles to add a specific product to selected Collection 
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_product_to_collection_ajax() {

		global $current_user;

		check_ajax_referer( 'woo_cll_add_product_to_collection', 'security' );
		
		//Initilize collection flag
		$collflag	= false;
		
		//Get User Id
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

		//Get all Messages
		$messages	= woo_cll_messages();

		$coll_id        = isset( $_POST['coll_id'] ) ? absint( $_POST['coll_id'] ) : 0;
		$coll_productid	= isset( $_POST['coll_productid'] ) ? absint( $_POST['coll_productid'] ) : 0;
		$html_type		= isset( $_POST['html_type'] ) ? sanitize_text_field( wp_unslash( $_POST['html_type'] ) ) : '';
		$variations		= isset( $_POST['variations'] ) && is_array( $_POST['variations'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['variations'] ) ) : '';

		if ( ! $coll_id || ! woo_cll_user_can_update_collection( $coll_id ) ) {
			woo_cll_ajax_deny( isset( $messages['prevent_add_access'] ) ? $messages['prevent_add_access'] : '' );
		}

		//Get title if exist
		$coll_producttitle = woo_cll_get_product_title( $coll_productid );		
	
	
		// get collection description
		$collitem_disc = isset( $_POST['collitem_disc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['collitem_disc'] ) ) : '';

		// Get post author id
		$author_id = get_post_field( 'post_author', $coll_id );
		
		// check for post parent
		$main_id = wp_get_post_parent_id($coll_productid);
		$variation_id = $coll_productid;
		
		// Check if empty parent id
		if( empty($main_id) ) {
			
			$main_id = $coll_productid;
			$variation_id = '';
		}
		
		// Check collection button is enable
		if( !woo_cll_collection_btn_isenable($main_id, $variation_id) ) {
			
			$response['error'] = isset( $messages['can_not_add_product'] ) ? $messages['can_not_add_product'] : '';

			echo wp_json_encode($response);
			exit;
		}
		
		//Products per collection are unlimited in this version

		//Get collection items
		$collection_items = woo_cll_product_available_in_collection( $coll_id, $coll_productid, $author_id );
		
		if( !empty( $collection_items ) ) { // check if Product allready exist in that collection or not
			
			$response['error'] = isset( $messages['already_added'] ) ? $messages['already_added'] : '';

			echo wp_json_encode( $response );
			exit;
		}
		
		//Hook for add to collection after
		do_action('woo_cll_add_to_collection_save_data_after' );

		//get next menu order
		$next_menu_order	= $this->model->woo_cll_get_coll_item_next_manu_order( $coll_id );

		$args = array(
					'coll_id'			=> $coll_id,
					'coll_productid'	=> $coll_productid,
					'collitem_disc'		=> $collitem_disc,
					'variations'		=> $variations,
				);
								
		//Add product to collection
		$collection_item_id = $this->model->woo_cll_add_product_to_collection( $args );
		
		$contenthtml = '';

		ob_start();
		
		if( $html_type == 'admin_side_meta' ) {
			//the nonce of this request is verified at the top of the function
			$fil_post_type = ! empty( $_POST['post_type'] ) ? sanitize_key( wp_unslash( $_POST['post_type'] ) ) : '';
			echo wp_kses( (string) $this->model->woo_cll_get_admin_products_by_collection_id( $coll_id, $fil_post_type ), woo_cll_admin_products_allowed_html() );
		} else {
			do_action( 'woo_cll_add_to_collection_success_popup', $coll_productid, $coll_id , $coll_producttitle, $collection_item_id );	
		}
		$contenthtml .= ob_get_clean();

		//Responce array for add to collection
		$response['success'] 	 = esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce');
		$response['successhtml'] = $contenthtml;

		echo wp_json_encode( $response );

		//Must write exit to return proper result in ajax
		exit;
	}

	/**
	 * AJAX Call for Create Collection
	 * 
	 * Handles AJAX Call for create Collection
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_create_collection() {

		global $current_user;

		check_ajax_referer( 'woo_cll_create_collection', 'security' );

		//Get meta prefix
		$prefix		= WOO_CLL_META_PREFIX;

		//Get collection post type
		$post_type = WOO_CLL_POST_TYPE_COLL;

		//Get user Id
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

		//Get Guest option
		$cl_guest_options = get_option( 'woo_cll_guest_options' );

		//Get all Messages
		$messages	= woo_cll_messages();

		//Collections per user are unlimited in this version

		$collname	= isset( $_POST['collname'] ) ? sanitize_text_field( wp_unslash( $_POST['collname'] ) ) : '';

		//the placeholder text of the title field is not a title
		/* translators: %s: Collection label, singular */
		if( $collname == sprintf( __("Give your %s title.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular() ) ) {
			$collname	= '';
		}

		if ( !is_user_logged_in() && $cl_guest_options != 'yes' ) { // check if user is not logged in, then not allow to create a collection

			$response['error'] = isset( $messages['create_must_login'] ) ? $messages['create_must_login'] : '';

			echo wp_json_encode($response);
			exit;
		}

		if( empty( $collname ) ) { // check if collection title is empty

			$response['error'] = isset( $messages['coll_valid_error'] ) ? $messages['coll_valid_error'] : '';

			echo wp_json_encode( $response );
			exit;
		}

		//Collection data arguments
		$collargs = array(
						'post_title'	=> $collname,
						'post_type'		=> $post_type,
						'post_author'	=> $user_ID,
						'post_status'	=> 'publish',
					);

		//Get collection is exist or not
		$coll_exists = $this->model->woo_cll_collection_exists( $collargs );
		
		if( $coll_exists ) { // check if collection title is Exist or not
			
			$response['error'] = isset( $messages['coll_already_exist'] ) ? $messages['coll_already_exist'] : '';
			
			echo wp_json_encode( $response );
			exit;
		}
		
		// collection argument
		$new_collection_args	= array(
									'post_type' 	=> $post_type,
									'post_status' 	=> 'publish',
									'post_title' 	=> $collname,
									'post_content' 	=> !empty( $_POST['coll_desc'] ) ? wp_slash( sanitize_textarea_field( wp_unslash( $_POST['coll_desc'] ) ) ) : '', //wp_insert_post() expects slashed data
									'post_author' 	=> $user_ID,
									'menu_order' 	=> 0,
									'comment_status'=> 'closed'
								);

		//A new collection is always created public, which is what makes its
		//share link work.

		//create new collection
		$new_collection_id		= wp_insert_post( $this->model->woo_cll_escape_slashes_deep( $new_collection_args ) );
		
		//Create access tocken for guest option
		woo_cll_create_token( $new_collection_id );
		
		$response['success'] 	= isset( $messages['coll_create_success'] ) ? $messages['coll_create_success'] : '';
		$response['collid'] 	= $new_collection_id;
		$response['colltitle'] 	= $collname;
		
		echo wp_json_encode( $response );				
		exit;
	}
	
	/**
	 * AJAX Call for show item details
	 * 
	 * Handles AJAX Call for show item details popup
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_coll_item_details() {

		check_ajax_referer( 'woo_cll_coll_item_details', 'security' );
			
		//Initilize content
		$content = '';

		//Get collection view page end point
		$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
		$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

		//Get Collection ID
		$coll_id = isset( $_POST['coll_id'] ) ? absint( $_POST['coll_id'] ) : 0;
	
		//Get Collection Item ID
		$coll_item_id	= isset( $_POST['coll_item_id'] ) ? absint( $_POST['coll_item_id'] ) : 0;
		
		//Get Product ID
		$product_id		= isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;

		$messages = woo_cll_messages();
		$deny_msg = isset( $messages['coll_not_available'] ) ? $messages['coll_not_available'] : '';

		//the item must belong to the collection, and the visitor must be allowed to see that collection
		if ( ! $coll_id || ! woo_cll_user_can_view_collection( $coll_id )
			|| WOO_CLL_POST_TYPE_COLLITEMS !== get_post_type( $coll_item_id )
			|| (int) wp_get_post_parent_id( $coll_item_id ) !== $coll_id ) {
			woo_cll_ajax_deny( $deny_msg );
		}

		//use the product saved on the collection item, not any product ID sent in the request
		$item_product_id = absint( get_post_meta( $coll_item_id, WOO_CLL_META_PREFIX . 'coll_product_id', true ) );
		if ( $item_product_id ) {
			$product_id = $item_product_id;
		}

		$PostTypes = get_post_type($product_id);

		//only the details of a product the visitor may read: published and not password protected (a variation follows its parent product)
		$status_id = ( 'product_variation' === $PostTypes && wp_get_post_parent_id( $product_id ) ) ? wp_get_post_parent_id( $product_id ) : $product_id;

		if ( ! $product_id || ( ! current_user_can( 'read_post', $status_id ) && ( 'publish' !== get_post_status( $status_id ) || post_password_required( $status_id ) ) ) ) {
			woo_cll_ajax_deny( $deny_msg );
		}

		if( $PostTypes != 'product' && $PostTypes != 'product_variation' ){
			ob_start();
				// to show collection item popup
				do_action( 'woo_cll_collection_item_custom_post_details_container', $coll_item_id,  $coll_id );
			$content .= ob_get_clean();
		} else {

			//Get Product Data
			$_product 	= woo_cll_wc_get_product( $product_id );

			ob_start();
			
			// to show collection item popup
			do_action( 'woo_cll_collection_item_details_container', $coll_item_id, $_product, $coll_id );
			
			$content .= ob_get_clean();
		}
		//Responce array for collenction insert or update
		$response['success'] = esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
		$response['html'] 	 = $content;
		
		echo wp_json_encode( $response );
		
		//Must write exit to return proper result in ajax
		exit;
	}
	
	/**
	 * AJAX Call for Delete Collection
	 * 
	 * Handles AJAX Call for delete a collection
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_collection_delete() {
		
		global $current_user;

		$messages = woo_cll_messages();

		// Verify nonce
		if ( !isset( $_POST['woo_cll_delete_nonce'] ) || !wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woo_cll_delete_nonce'] ) ), 'woo_cll_collection_delete_nonce' ) ) {
			woo_cll_ajax_deny();
		}

		$coll_id = isset( $_POST['coll_id'] ) ? absint( $_POST['coll_id'] ) : 0;

		if ( ! $coll_id || ! woo_cll_user_owns_collection( $coll_id ) ) {
			woo_cll_ajax_deny();
		}

		//the author can delete their own collection ( customers have no delete_posts capability ), anyone else needs the delete capability
		if ( is_user_logged_in() && (int) get_post_field( 'post_author', $coll_id ) !== get_current_user_id() && ! current_user_can( 'delete_post', $coll_id ) ) {
			woo_cll_ajax_deny();
		}
		
		//Get current user name
		$user_name	= isset( $current_user->user_login ) ? $current_user->user_login : '';

		$coll_list_url = '';

		$isdelete = $this->model->woo_cll_post_delete( $coll_id ); // delete collection by id
		
		if( $isdelete == true ) {
			
			// get collection pag url by username
			$coll_list_url = $this->model->woo_cll_get_collection_page_url( $user_name );

			//Responce array for collenction delete success
			$response['success'] 	= esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
			$response['successurl'] = $coll_list_url;
			
			echo wp_json_encode( $response );
			
			//Must write exit to return proper result in ajax
			exit;			
		}
		
		//Responce array for collenction delete error
		$response['error'] = esc_html__( 'error', 'doket-collections-wishlist-for-woocommerce' );
		
		echo wp_json_encode( $response );
		
		//Must write exit to return proper result in ajax
		exit;			
	}
	
	/**
	 * AJAX Call for Delete Collection Item
	 * 
	 * Handles AJAX Call for delete a collection item
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_collection_item_delete() {

		check_ajax_referer( 'woo_cll_collection_item_delete', 'security' );

		//Get all Messages
		$messages	= woo_cll_messages();

		//Get Collection Item ID
		$coll_item_id = isset( $_POST['coll_item_id'] ) ? absint( $_POST['coll_item_id'] ) : 0;

		if ( ! $coll_item_id || ! woo_cll_user_owns_collection_item( $coll_item_id ) ) {
			woo_cll_ajax_deny( isset( $messages['something_wrong'] ) ? $messages['something_wrong'] : '' );
		}
		
		//Get collection id of collection item
		$coll_id	= wp_get_post_parent_id( $coll_item_id ); 

		$isdelete 	= $this->model->woo_cll_post_delete( $coll_item_id ); // delete collection item by id
		
		if( $isdelete == true ) {
	
			//Get total price
			$totalprice	= $this->model->woo_cll_collection_products_total_price( $coll_id );

			//Responce array for collenction item delete success
			$response['totalprice'] = $totalprice;
			$response['success'] 	= esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
			
			echo wp_json_encode( $response );
			
			//Must write exit to return proper result in ajax
			exit;			
		}
		
		//Responce array for collenction delete error
		$response['error'] = isset( $messages['something_wrong'] ) ? $messages['something_wrong'] : '';
		
		echo wp_json_encode( $response );
		
		//Must write exit to return proper result in ajax
		exit;			
	}

	/**
	 * Update Collection Cover Image
	 * 
	 * Handles Update a collection Cover Image
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_collection_coverimg_update() {

		check_ajax_referer( 'woo_cll_collection_coverimg_update', 'security' );
		
		//Get Collection ID product ID
		$coll_id      = isset( $_POST['coll_id'] ) ? absint( $_POST['coll_id'] ) : 0;
		$coll_item_id = isset( $_POST['coll_item_id'] ) ? absint( $_POST['coll_item_id'] ) : 0;

		if ( ! $coll_id || ! $coll_item_id || ! woo_cll_user_owns_collection( $coll_id ) ) {
			woo_cll_ajax_deny();
		}

		if ( WOO_CLL_POST_TYPE_COLLITEMS !== get_post_type( $coll_item_id ) || (int) wp_get_post_parent_id( $coll_item_id ) !== $coll_id ) {
			woo_cll_ajax_deny();
		}
		
		//update product id when both are not empty
		if( !empty( $coll_id ) && !empty( $coll_item_id ) ) {
			
			//collection item sort by menu order
			$coll_item_arg	= array(
									'post_parent'	=> $coll_id,
									'posts_per_page'=> -1,
								);
			
			//Collections Data
			$collectiions_data	= $this->model->woo_cll_get_collection_items( $coll_item_arg );
			
			if( !empty( $collectiions_data ) ) {// collection data
				
				$menu_order	= 1;
				
				// set this collection item to first position
				wp_update_post( array( 'ID' => $coll_item_id, 'menu_order' => 0 ) );
				
				foreach ( $collectiions_data as $collection ) {
					
					//get collection item id
					$order_item_id	= isset( $collection['ID'] ) ? $collection['ID'] :'';
					
					if( $order_item_id == $coll_item_id ) continue;
					
					// update collection item arguments
					$save_post_menu_order	= array(
													'ID'			=> $order_item_id,
													'menu_order'	=> $menu_order
												);
					
					// update collection item menu_order
					wp_update_post( $save_post_menu_order );
					
					$menu_order++;
				}
			}
			
			//Responce array for collenction cover update success
			$response['success'] 	= esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
			
			echo wp_json_encode( $response );
			
			//Must write exit to return proper result in ajax
			exit;
		}
		
		//Responce array for collenction cover update error
		$response['error'] = esc_html__( 'error', 'doket-collections-wishlist-for-woocommerce' );
		
		echo wp_json_encode( $response );
		
		//Must write exit to return proper result in ajax
		exit;			
	}
	
	/**
	 * Update Collection
	 * 
	 * Handles Update a collection details
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_collection_update() {

		check_ajax_referer( 'woo_cll_collection_update', 'security' );
		
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- serialized form string, parsed with parse_str() below and every field sanitized after that.
		$coll_data = isset( $_POST['coll_data'] ) ? wp_unslash( $_POST['coll_data'] ) : '';
		
		// get deserialize post data
		parse_str( $coll_data, $coll_details );

		//Get Collection ID , title, discription, item description
		$coll_id = isset( $coll_details['woocl_collection_id'] ) ? absint( $coll_details['woocl_collection_id'] ) : 0;

		if ( ! $coll_id || ! woo_cll_user_owns_collection( $coll_id ) ) {
			woo_cll_ajax_deny();
		}

		$coll_title			= isset($coll_details['woocl_coll_title']) ? $this->model->woo_cll_escape_slashes_deep( $coll_details['woocl_coll_title'] ) : '';
		$coll_description	= isset($coll_details['woocl_coll_desc']) ? $coll_details['woocl_coll_desc'] : '';
		$allow_editor 		= get_option( 'woo_cll_enable_editor_coll_desc' );

		//Check and escape html and slashes
		if( $allow_editor == 'yes') {
			$coll_description = $this->model->woo_cll_escape_slashes_deep( $coll_description, true, true ); //editor on: keep the HTML wp_kses_post() allows
		} else if(apply_filters( 'woo_cll_collection_discription_escape_slashes_deep', true ) || $allow_editor == 'no'){
			$coll_description = $this->model->woo_cll_escape_slashes_deep( $coll_description);
		}

		$coll_items			= isset($coll_details['woocl_coll_item_disc']) ? $coll_details['woocl_coll_item_disc'] : '';

		$item_page_url 	= $this->model->woo_cll_get_collection_item_page_url( $coll_id );//get collection item page url
			
		if( !empty( $coll_id ) || !empty( $coll_items ) ) {//if collection id and collection item description array not empty
			
			//update title when not empty
			if( !empty( $coll_title ) ) {
				
				$coll_details = array(
				      					'ID'           => $coll_id,
				      					'post_title'   => $coll_title,
				      					'post_content' => $coll_description
				  					);
				
				// update collection
				wp_update_post( $coll_details );
			}
			
			if( !empty( $coll_items ) && is_array( $coll_items ) ) { // if not empty collection item
				
				foreach ( $coll_items as $key => $value ) {
	
					$item_id = absint( $key );

					//skip entries that are not in the form's shape ( an array with a text 'desc' ), or are not an item of this collection
					if ( ! $item_id || ! is_array( $value ) || ! isset( $value['desc'] ) || ! is_string( $value['desc'] )
						|| WOO_CLL_POST_TYPE_COLLITEMS !== get_post_type( $item_id ) || (int) wp_get_post_parent_id( $item_id ) !== $coll_id ) {
						continue;
					}

					if( !empty( $item_id ) ) {//if item id not empty 
	
						$item_desc 	= array(
						      					'ID'           => $item_id,
						      					'post_content' => $this->model->woo_cll_escape_slashes_deep( $value['desc'] )
						  					);
						
						// update collection item description
						wp_update_post( $item_desc );
					}
				}
			}
			
			//Responce array for collenction status update success
			$response['success'] 	= esc_html__( 'Success', 'doket-collections-wishlist-for-woocommerce' );
			$response['successurl'] = $item_page_url;
			
			echo wp_json_encode( $response );
			
			//Must write exit to return proper result in ajax
			exit;			
		}
		
		//Responce array for collenction status update error
		$response['error'] 	= esc_html__( 'error', 'doket-collections-wishlist-for-woocommerce' );
		
		echo wp_json_encode( $response );
		exit;
	}
	
	/**
	 * Share via Email
	 * 
	 * Handles Ajax for Share via email
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_coll_item_email_share() {

		check_ajax_referer( 'woo_cll_coll_item_email_share', 'security' );
		
		// sender details
		$coll_id = isset( $_POST['coll_id'] ) ? absint( $_POST['coll_id'] ) : 0;

		$messages = woo_cll_messages();

		//public collections can be shared by anyone, private ones only by their owner
		if ( ! $coll_id || ! woo_cll_user_can_share_collection( $coll_id ) ) {
			woo_cll_ajax_deny( $messages['email_share_denied'] );
		}

		//one share per visitor within the interval, so the form cannot be used to send bulk mail
		$remote_ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$limit_key  = 'woo_cll_share_' . md5( is_user_logged_in() ? 'user_' . get_current_user_id() : 'ip_' . $remote_ip );
		$interval   = woo_cll_get_share_email_interval();

		if ( $interval && get_transient( $limit_key ) ) {
			woo_cll_ajax_deny( $messages['email_share_wait'] );
		}

		$sender_name 	= isset( $_POST['sender_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_name'] ) ) : '';
		$sender_email 	= isset( $_POST['sender_email'] ) ? sanitize_email( wp_unslash( $_POST['sender_email'] ) ) : '';
	
		$friend_emails 	= isset( $_POST['friend_emails'] ) ? sanitize_text_field( wp_unslash( $_POST['friend_emails'] ) ) : '';
		$site_name 		= get_bloginfo('name');
	
		$message 		= isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		//make link on sender email and site url 
		$site_url		= '<a href="' . esc_url( get_site_url() ) . '">' . esc_html( get_site_url() ) . '</a>';//get site url
		
		$sharelink 		= woo_cll_get_collection_share_url( $coll_id ); // get collection share link
	
	    // validation
	    if ( empty( $sender_name ) || ! is_email( $sender_email ) || ! woo_cll_validate_share_emails( $friend_emails ) ) {
	        $has_error = true;
	    }

		if ( ! isset( $has_error ) ) {//no error then all mailing process

			//Get All Data for share collection
			$share_data	= array(
									'sender_name'	=> $sender_name,
									'sender_email'	=> $sender_email,
									'friend_emails'	=> $friend_emails,
									'message'		=> $message,
									'sharelink'		=> $sharelink,
									'site_url'		=> $site_url,
									'site_name'		=> $site_name,
								);
			
			
	        // Fires after share email collection field validated.
	       do_action( 'woo_cll_share_collection_email', $share_data );

			if ( $interval ) {
				set_transient( $limit_key, 1, $interval );
			}

			//response for success mail done
			$response['success'] = esc_html__( 'Success','doket-collections-wishlist-for-woocommerce' );
		 
			echo wp_json_encode( $response );
			exit;
		}
		
		//response for error
		$friend_count        = count( array_unique( array_map( 'strtolower', array_filter( array_map( 'trim', explode( ',', $friend_emails ) ) ) ) ) );
		$response['error']   = esc_html__( 'Error','doket-collections-wishlist-for-woocommerce' );
		$response['message'] = ( $friend_count > woo_cll_get_share_email_max_recipients() ) ? $messages['email_fri_max_error'] : $messages['email_fri_valid_error'];

		echo wp_json_encode( $response );
		exit;
	}

	/**
	 * Add Product to Cart
	 * 
	 * Handles Ajax for add product to woocommerce cart
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_to_cart_process() {
		
		global $woocommerce;

		check_ajax_referer( 'woo_cll_add_to_cart', 'security' );

		// Get Product Id if exist
		$product_id 	= isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : '';

		// Get Variation Id if exist
		$variation_id 	= isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- JSON string, decoded below and every value sanitized.
		$variations_raw = isset( $_POST['variation_data'] ) ? wp_unslash( $_POST['variation_data'] ) : '';
		$variations     = is_string( $variations_raw ) ? json_decode( $variations_raw, true ) : array();
		$variations     = is_array( $variations ) ? array_map( 'sanitize_text_field', $variations ) : array();

		if( !is_user_logged_in() ) {//If user not log
			$woocommerce->session->set_customer_session_cookie(true);
		}

		$cart_responce	= '';
		if( !empty( $product_id ) && empty( $variation_id ) ) {//check if simple product

			//Cart Responce
			$cart_responce	= $woocommerce->cart->add_to_cart( $product_id );			
		
		} elseif ( !empty( $product_id ) && !empty( $variation_id ) ) {//check if variation available
			
			//Check if selected variation not exists in collection item
			if( empty( $variations ) ) {

				//Get object of product variation class
				$variation_data	= new WC_Product_Variation( $variation_id );
				$variations		= $variation_data->get_variation_attributes();
			}

			//Cart Responce
			$cart_responce	= $woocommerce->cart->add_to_cart( $product_id, 1, $variation_id, $variations );
		}
		
		ob_start();
		wc_print_notices();
		$message = ob_get_clean();
		
		if( !empty( $cart_responce ) ) {//check if product added to cart successfully
			
			//response for success
			$response['success']	= esc_html__( 'Success','doket-collections-wishlist-for-woocommerce' );			
			$response['message']	= $message;			
		} else {
			
			//response for success
			$response['error']		= esc_html__( 'error','doket-collections-wishlist-for-woocommerce' );
			$response['message']	= $message;
		}
	 	
		echo wp_json_encode( $response );
		exit;
	}
	
	/**
	 * Template Redirect
	 * 
	 * Handle to redirect on collection listing and single collection page
	 * which are set in the collection setting
	 * When open CPT collection listing and CPT collection single page 
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_template_redirect() {

		global $post;

		//Get collection view page end point
		$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
		$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

		//Get collection edit end point
		$woo_cll_edit_slug	= get_option( 'woo_cll_edit_collection_text' );
		$woo_cll_edit_slug	= trim( $woo_cll_edit_slug ) != '' ? $woo_cll_edit_slug : 'edit-collection';

		//Get user endpoint
		$woo_cll_user_slug	= get_option( 'woo_cll_collection_author_text' );
		$woo_cll_user_slug	= trim( $woo_cll_user_slug ) != '' ? $woo_cll_user_slug : 'collection-author';

		$post_id				= isset( $post->ID ) ? $post->ID : '';
		$coll_item_page			= get_option( 'woo_cll_coll_items_page' );
		$collection_page_url	= $this->model->woo_cll_get_collection_page_url();

		if ( is_single() && get_post_type() == WOO_CLL_POST_TYPE_COLL ) {//check it is single collection page

			$coll_item_page_url	= $this->model->woo_cll_get_collection_item_page_url( $post_id );

			wp_safe_redirect( $coll_item_page_url );
			exit;

		} else if ( is_front_page() && get_post_type() == WOO_CLL_POST_TYPE_COLL ) {//check it is collection listing page

			if( !empty( $collection_page_url ) ) {

				wp_safe_redirect( $collection_page_url );
				exit;
			}
		}

		//If invalid collection pages
		if ( ( woo_cll_is_invalid_page( $woo_cll_view_slug ) 
			|| ( woo_cll_is_invalid_page( $woo_cll_edit_slug ) ) 
				|| woo_cll_is_invalid_page( $woo_cll_user_slug ) ) ) {

					if( !empty( $collection_page_url ) ) {
						wp_safe_redirect( $collection_page_url );
						exit;
					}
		}
	}

	/**
	 * Adding Hooks
	 * 
	 * Adding proper hooks for the public pages.
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_rewrite_tag() {

		//Get collection view page end point
		$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
		$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

		//Get collection edit end point
		$woo_cll_edit_slug	= get_option( 'woo_cll_edit_collection_text' );
		$woo_cll_edit_slug	= trim( $woo_cll_edit_slug ) != '' ? $woo_cll_edit_slug : 'edit-collection';

		//Get user endpoint
		$woo_cll_user_slug	= get_option( 'woo_cll_collection_author_text' );
		$woo_cll_user_slug	= trim( $woo_cll_user_slug ) != '' ? $woo_cll_user_slug : 'collection-author';

		add_rewrite_tag( '%'.$woo_cll_view_slug.'%', '([^/]+)');
		add_rewrite_tag( '%'.$woo_cll_edit_slug.'%', '([^/]+)');
	}

	/**
	 * Add My Colection Menu In Admin Bar
	 * 
	 * Handle to add my colection menu in admin bar
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_action_admin_bar_menu( $wp_admin_bar ) {

		global $current_user;

		//Get User ID
		$user_name	= isset( $current_user->user_login ) ? $current_user->user_login : '';

		if( !empty( $user_name ) ) {//If user is not empty

			$mycoll_url	= $this->model->woo_cll_get_collection_page_url( $user_name );

			if( !empty( $mycoll_url ) ) {//Get my collection URL

				$wp_admin_bar->add_group( array(
					'parent' => 'my-account',
					'id'     => 'woo-cll-mycoll',
				));

				$wp_admin_bar->add_menu( array(
					'parent'	=> 'woo-cll-mycoll',
					'id'		=> 'my-collection',
					/* translators: %s: Collection label, singular */
					'title'		=> sprintf( esc_html__( 'My %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					'href'		=> esc_url($mycoll_url)
				) );
			}
		}
	}

	/**
	 * Get Collection Data For Pagination Loop
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_get_loop_content() {

		check_ajax_referer( 'woo_cll_get_loop_content', 'security' );

		global $wp, $woo_cll_shortcode, $woo_cll_model;
		
		// Declare required variables
		$cl_get_collection_orderby = $cl_get_collection_order = $cl_get_collection_array = '';

		//Get meta prefix
		$prefix = WOO_CLL_META_PREFIX;

		//Get all Messages
		$messages	= woo_cll_messages();

		//Get guest token
		$cl_token	= woo_cll_get_list_token();

		//Get user endpoint
		$collection_user_args	= get_option( 'woo_cll_collection_author_text' );
		$collection_user_args	= trim( $collection_user_args ) != '' ? $collection_user_args : 'collection-author';
		
		// Get option for collection sorting
		$cl_get_collection_sort_by 	= get_option( 'woo_cll_sort_collection_by' );
		
		// Explode setting for getting 'Orderby' and 'Order' settings
		$cl_get_collection_array 	= !empty ( $cl_get_collection_sort_by ) ? explode( '-', $cl_get_collection_sort_by ) : '';
		
		if ( ! empty ( $cl_get_collection_array ) && is_array ( $cl_get_collection_array ) ) {
			$cl_get_collection_orderby 	= !empty ( $cl_get_collection_array[0] ) ? $cl_get_collection_array[0] : '';
			$cl_get_collection_order 	= !empty ( $cl_get_collection_array[1] ) ? strtoupper( $cl_get_collection_array[1] ) : '';
		}

		$woo_cll_user			= isset( $wp->query_vars[$collection_user_args] ) ? $wp->query_vars[$collection_user_args] : '';
		$current_page			= isset( $_POST['current_page'] ) ? absint( $_POST['current_page'] ) : 2;
		$user_ID				= isset( $_POST['data_author'] ) ? absint( $_POST['data_author'] ) : 0;
		$per_page_count 		= get_option( 'woo_cll_pagination_options' );
		$per_page_count 		= !empty( $per_page_count )? $per_page_count : WOO_CLL_POST_PER_PAGE;

		// Private collections only for their owner, everyone else sees published ones (same rule as page 1)
		$post_status			= ( $user_ID && is_user_logged_in() && get_current_user_id() === $user_ID ) ? array( 'publish', 'private' ) : array( 'publish' );

		$args = array(
						'author' 		 => $user_ID,
						'post_status'	 => $post_status,
						'posts_per_page' => $per_page_count,
						'paged' 		 => $current_page,
						'orderby'		 => !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date', // Set Orderby as of Global settings, 'date' if not set
						'order'   		 => !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC', // Set order as of Global settings, 'DESC' if not set
					);

		if( empty( $user_ID ) ) {

			//Arguments for guest user collection
			$args = array(
							'meta_query'	=> array(
													'relation' => 'OR',
													array(
															'key' 		=> $prefix.'cl_token',
															'compare'	=> 'NOT EXISTS'
														),
													array( 
															'key' 	=> $prefix.'cl_token', 
															'value' => $cl_token
														)
													),
							'post_status'	 => array( 'publish' ),
							'posts_per_page' => $per_page_count,
							'paged' 		 => $current_page,
							'orderby'		 => !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date', // Set Orderby as of Global settings, 'date' if not set
							'order'   		 => !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC', // Set order as of Global settings, 'DESC' if not set
						);
		}

		//Change order and order by if sorting
		if ( ! empty( $_POST['sort'] ) ) {
			woo_cll_apply_sort_to_query_args( $args, sanitize_text_field( wp_unslash( $_POST['sort'] ) ) );
		}

		//Get Collection data
		$collections	= $woo_cll_model->woo_cll_get_collections( $args );
		
		if( !empty( $collections ) ) {
			
			//the loop templates escape every value at output
			do_action( 'woo_cll_collection_listing_loop', $collections, $user_ID );
		} else {
			
			$no_coll_found	= isset( $messages['no_coll_found'] ) ? $messages['no_coll_found'] : '';
			echo "<div id='no-collection-loop' class='no-collection-loop'>" . wp_kses_post( $no_coll_found ) . "</div>";
		}
		
		exit;
	}
	
	/**
	 * Get Collection Data For Pagination Loop
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_item_get_loop_content() {

		check_ajax_referer( 'woo_cll_item_get_loop_content', 'security' );
		
		global $wp, $woo_cll_shortcode, $woo_cll_model;
		
		// Declare required variables
		$cl_get_collection_orderby = $cl_get_collection_order = $cl_get_collection_array = '';

		//Get all Messages
		$messages	= woo_cll_messages();
		
		// Get Collection Item List by option
		$cl_sort_collection_item_by = get_option( 'woo_cll_sort_collection_item_by' );
		
		// Explode setting for getting 'Orderby' and 'Order' settings
		$cl_get_collection_array 	= !empty ( $cl_sort_collection_item_by ) ? explode( '-', $cl_sort_collection_item_by ) : '';
		
		if ( ! empty ( $cl_get_collection_array ) && is_array ( $cl_get_collection_array ) ) {
			$cl_get_collection_orderby 	= !empty ( $cl_get_collection_array[0] ) ? $cl_get_collection_array[0] : '';
			$cl_get_collection_order 	= !empty ( $cl_get_collection_array[1] ) ? strtoupper( $cl_get_collection_array[1] ) : '';
		} 
		$current_page			= isset( $_POST['current_page'] ) ? absint( $_POST['current_page'] ) : 2;
		$coll_id				= isset( $_POST['woocl_coll_id'] ) ? absint( $_POST['woocl_coll_id'] ) : 0;

		//only load items of a collection the visitor may see (public, or private and owned by the visitor)
		if ( ! woo_cll_user_can_view_collection( $coll_id ) ) {
			$no_coll_item_found	= isset( $messages['no_coll_item_found'] ) ? $messages['no_coll_item_found'] : '';
			echo "<div id='no-collection-loop' class='no-collection-loop'>" . wp_kses_post( $no_coll_item_found ) . "</div>";
			exit;
		}

		$per_page_count 		= get_option( 'woo_cll_pagination_options' );
		$per_page_count 		= !empty( $per_page_count )? $per_page_count : WOO_CLL_POST_PER_PAGE;
		$args = array(
						'post_parent'		=> $coll_id,
						'posts_per_page'	=> $per_page_count,
						'paged'				=> $current_page,
						'orderby'			=> !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date', // Set Orderby as of Global settings, 'date' if not set
						'order'				=> !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC' // Set order as of Global settings, 'DESC' if not set
					);

		//Change order and order by if sorting
		if ( ! empty( $_POST['sort'] ) ) {
			woo_cll_apply_sort_to_query_args( $args, sanitize_text_field( wp_unslash( $_POST['sort'] ) ) );
		}

		//Get Collection data
		$coll_items	= $woo_cll_model->woo_cll_get_collection_items( $args );
		
		if( !empty( $coll_items ) ) {
			
			//the loop templates escape every value at output
			do_action( 'woo_cll_collection_item_listing_loop', $coll_items, $coll_id, false );
		} else {
			
			$no_coll_item_found	= isset( $messages['no_coll_item_found'] ) ? $messages['no_coll_item_found'] : '';
			echo "<div id='no-collection-loop' class='no-collection-loop'>" . wp_kses_post( $no_coll_item_found ) . "</div>";
		}
		
		exit;
	}

	/**
	 * Add custom email notification to woocommerce
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_add_email_notification( $email_actions ) {
		
		$email_actions[]	= 'woo_cll_share_collection_email';
		
		return $email_actions;
	}
	
	

	/**
	 * Display Collection to WooCommerce My Account page
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_woocommerce_account_page_collection() {

		$no_of_collections	=  woo_cll_get_no_of_collection_on_my_account_page();

		//Only published collections are listed, so a private collection left
		//behind by another release is never shown on the My Account page.
		$args = array(
						'post_status'	 	=> array( 'publish' ),
						'posts_per_page' 	=> $no_of_collections,
						'paged'	 		 	=> 1,							
						/* translators: %s: Collection label, plural */
						'collection_title'	=> sprintf( esc_html__( 'My %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),							
						'enable_see_all'	=> 'true',							
						'show_count'		=> 'true',
						'fixed_coll'	 	=> true
					);
		
		woo_cll_my_collections( apply_filters( 'woo_cll_woocommerce_account_page_collection_args', $args ) );
	}


	/**
	 * Track viewed collections & their order
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function woo_cll_track_collection_recent_viewed() {

		if ( ! is_active_widget( false, false, 'woo_cll_recently_viewed_collections', true ) ) {
			return;
		}

		global $wp;

		//Get collection view page end point
		$woo_cll_view_slug	= woo_cll_get_slug( 'view' );

		//Get Collection id
		$coll_id	= !empty( $wp->query_vars[$woo_cll_view_slug] ) ? absint( $wp->query_vars[$woo_cll_view_slug] ) : 0;
		
		if ( empty( $_COOKIE['woo_cll_recently_viewed'] ) ) {
			$viewed_collections = array();
		} else {
			$viewed_collections = array_filter( array_map( 'absint', explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['woo_cll_recently_viewed'] ) ) ) ) );
		}
	
		if ( ! in_array( $coll_id, $viewed_collections ) ) { 
			$coll_arr	= array( $coll_id );
			$viewed_collections = array_merge( $coll_arr , $viewed_collections );
		} else {
			$coll_arr	= array( $coll_id );
			$key = array_search($coll_id, $viewed_collections);
			unset($viewed_collections[$key]);
			$viewed_collections = array_merge( $coll_arr, $viewed_collections );
		}

		if ( sizeof( $viewed_collections ) > 15 ) {
			array_shift( $viewed_collections );
		}

		// Store for session only
		wc_setcookie( 'woo_cll_recently_viewed', implode( '|', $viewed_collections ) );
	}

	


	/**
	 * Adding Hooks
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function add_hooks() {
		
		// add action to call function after add to cart button 
		add_action( 'woocommerce_after_add_to_cart_button', array( $this, 'woo_cll_add_to_collection_button' ) );		
		
		//Add to collection button on shop page
		add_action( 'woocommerce_after_shop_loop_item', array( $this, 'woo_cll_add_to_collection_button' ) );
		
		//add to collection & item details  popup wrapper
		add_action( 'wp_footer', array( $this, 'woo_cll_create_collection_popups_wrapper' ) );
		
		//add action to call ajax for show dropbox
		add_action( 'wp_ajax_woo_cll_show_add_to_collection_content', array( $this, 'woo_cll_show_add_to_collection_content' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_show_add_to_collection_content', array( $this, 'woo_cll_show_add_to_collection_content' ) );
		
		//add action to call ajax for add product to collection
		add_action( 'wp_ajax_woo_cll_add_product_to_collection', array($this, 'woo_cll_add_product_to_collection_ajax'));
		add_action( 'wp_ajax_nopriv_woo_cll_add_product_to_collection', array($this, 'woo_cll_add_product_to_collection_ajax'));
		
		//add action to call ajax for create collection
		add_action( 'wp_ajax_woo_cll_create_collection', array( $this, 'woo_cll_create_collection' ));
		add_action( 'wp_ajax_nopriv_woo_cll_create_collection', array( $this, 'woo_cll_create_collection' ) );
		
		//add action to call ajax for delete collection
		add_action( 'wp_ajax_woo_cll_collection_delete', array( $this, 'woo_cll_collection_delete' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_collection_delete', array( $this, 'woo_cll_collection_delete' ) );
		
		//add action to call ajax for delete collection item
		add_action( 'wp_ajax_woo_cll_collection_item_delete', array( $this, 'woo_cll_collection_item_delete' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_collection_item_delete', array( $this, 'woo_cll_collection_item_delete' ) );

		//add action to call ajax for change collection cover image
		add_action( 'wp_ajax_woo_cll_collection_coverimg_update', array( $this, 'woo_cll_collection_coverimg_update' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_collection_coverimg_update', array( $this, 'woo_cll_collection_coverimg_update' ) );
		
		//add action to call ajax for update collection details
		add_action( 'wp_ajax_woo_cll_collection_update', array( $this, 'woo_cll_collection_update' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_collection_update', array( $this, 'woo_cll_collection_update' ) );
		
		//add action to call ajax for show collection details popup
		add_action( 'wp_ajax_woo_cll_coll_item_details', array( $this, 'woo_cll_coll_item_details' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_coll_item_details', array( $this, 'woo_cll_coll_item_details' ) );
		
		//add action to call ajax for share via email
		add_action( 'wp_ajax_woo_cll_coll_item_email_share', array( $this, 'woo_cll_coll_item_email_share' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_coll_item_email_share', array( $this, 'woo_cll_coll_item_email_share' ) );
		
		//add action to call ajax for add to cart process
		add_action( 'wp_ajax_woo_cll_add_to_cart', array( $this, 'woo_cll_add_to_cart_process' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_add_to_cart', array( $this, 'woo_cll_add_to_cart_process' ) );
		
		//add action to call ajax for get collections data for pagination loop
		add_action( 'wp_ajax_woo_cll_get_loop_content', array( $this, 'woo_cll_get_loop_content' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_get_loop_content', array( $this, 'woo_cll_get_loop_content' ) );
		
		//add action to call ajax for get collection items data for pagination loop
		add_action( 'wp_ajax_woo_cll_item_get_loop_content', array( $this, 'woo_cll_item_get_loop_content' ) );
		add_action( 'wp_ajax_nopriv_woo_cll_item_get_loop_content', array( $this, 'woo_cll_item_get_loop_content' ) );

		//add action to call ajax for add selected products in cart

		//Redirect on collection listing or single collection page
		add_action( 'template_redirect', array( $this, 'woo_cll_template_redirect' ) );
		
		//Add rewite tags
		add_action( 'init', array( $this, 'woo_cll_add_rewrite_tag' ) );
		
		//Add menu in admin bar
		add_action( 'admin_bar_menu', array( $this, 'woo_cll_action_admin_bar_menu' ) );
		
		//add action for add custom notifications
		add_filter( 'woocommerce_email_actions', array( $this, 'woo_cll_add_email_notification' ) );
		

		//Check if my collections on WooCommerce My account page enabled
		if( get_option( 'woo_cll_enable_woo_myaccount_page' ) == 'yes' ) {

			// add action for collection to woocommerce myaccount page
			add_action( 'woocommerce_before_my_account', array( $this, 'woo_cll_woocommerce_account_page_collection' ) );
		}

		//add action for 
		add_action( 'woocommerce_single_product_summary', array( $this, 'woo_cll_add_col_btn_to_product_summary' ) );
		
		add_action( 'woocommerce_get_stock_html', array( $this, 'woo_cll_add_to_collection_button_html'), 10, 2 );

	}
}
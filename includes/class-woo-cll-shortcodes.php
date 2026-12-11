<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Shortcode Class
 * 
 * Handles adding Shortcode functionality to the front pages.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
class Woo_Cll_Shortcodes {

	public $model;

	public function __construct() {

		global $woo_cll_model;

		$this->model	= $woo_cll_model;
	}

	/**
	 * Woocommerce Collection Shortcode
	 * 
	 * Handles to display collection shortcode content
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_collection_shortcode( $atts, $content ) {

		//the text between the opening and closing shortcode tags is not used, the output
		//is built only from the plugin templates, which escape every value they print
		$content = '';

		global $wp;

		//Get collection view page end point
		$view_collection_args	= woo_cll_get_slug( 'view' );

		//Get collection edit end point
		$edit_collection_args	= woo_cll_get_slug( 'edit' );

		//Get user endpoint
		$collection_user_args	= woo_cll_get_slug( 'author');

		//if query vars is view page
		if( isset( $wp->query_vars[$view_collection_args] ) ) {

			$collction_id	= $wp->query_vars[$view_collection_args];
		
			$content		= $this->woo_cll_collection_product_lists( $atts, $content, $collction_id );

		} else if( isset( $wp->query_vars[$edit_collection_args] ) ) {

			$collction_id	= $wp->query_vars[$edit_collection_args];
			$content		= $this->woo_cll_collection_edit_page( $atts, $content, $collction_id );

		} else {

			$woo_cll_user	= isset( $wp->query_vars[$collection_user_args] ) ? $wp->query_vars[$collection_user_args] : '';
			$content		= $this->woo_cll_collection_lists( $atts, $content, $woo_cll_user );

		}
		
		return apply_filters( 'woo_cll_collection_shortcode', $content, $atts, $content );
	}

	/**
	 * Replace Shortcode with Custom
	 * Content for Collection Item Listing
	 *
	 * Handles to display Collection Item Listing Page
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_collection_product_lists( $atts, $content, $coll_id ) {

		global $current_user;
		
		// Declare required variables
		$cl_get_collection_orderby = $cl_get_collection_order = $cl_get_collection_array = '';

		//Get collection view page end point
		$woo_cll_view_slug	= get_option( 'woo_cll_view_collection_text' );
		$woo_cll_view_slug	= trim( $woo_cll_view_slug ) != '' ? $woo_cll_view_slug : 'view-collection';

		//Get current user Id
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

		//Get all Messages
		$messages	= woo_cll_messages();

		// get collection author id
		$coll_authorid	= get_post_field( 'post_author', $coll_id );
		
		// Get Collection Item List by option
		$cl_sort_collection_item_by = get_option( 'woo_cll_sort_collection_item_by' );
		
		// Explode setting for getting 'Orderby' and 'Order' settings
		$cl_get_collection_array 	= !empty ( $cl_sort_collection_item_by ) ? explode( '-', $cl_sort_collection_item_by ) : '';
		
		if ( ! empty ( $cl_get_collection_array ) && is_array ( $cl_get_collection_array ) ) {
			$cl_get_collection_orderby 	= !empty ( $cl_get_collection_array[0] ) ? $cl_get_collection_array[0] : '';
			$cl_get_collection_order 	= !empty ( $cl_get_collection_array[1] ) ? strtoupper( $cl_get_collection_array[1] ) : '';
		}

		if( empty( $coll_id ) ) { //check if collection id empty then error message

			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['empty_coll_id'] ) ? esc_html( $messages['empty_coll_id'] ) : '';
			$content .= '</p></div>';

			return $content;
		}

		//Check the ID is a collection the visitor may see (public, or private and owned by the visitor)
		if( ! woo_cll_user_can_view_collection( $coll_id ) ) {

			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['coll_not_available'] ) ? esc_html( $messages['coll_not_available'] ) : '';
			$content .= '</p></div>';

			return $content;
		}

		$per_page_count	= woo_cll_get_collection_per_page_count();

		$args = array( 
						'post_parent' 		=> $coll_id,
				);

		//Get Collection Items
		$args['posts_per_page']	= $per_page_count;
		$args['paged']			= 1;
		$args['orderby']        = !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date'; // Set Orderby as of Global settings, 'date' if not set
		$args['order']			= !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC'; // Set order as of Global settings, 'DESC' if not set

		//Change order and order by if sorting, the nonce of the sort form is verified in woo_cll_get_requested_sort()
		woo_cll_apply_sort_to_query_args( $args, woo_cll_get_requested_sort() );
		$coll_items = $this->model->woo_cll_get_collection_items( $args );
		$all_coll_item_count = $this->model->last_found_posts;
		
		ob_start();
		do_action( 'woo_cll_collection_item_listing', $coll_items, $coll_id, $all_coll_item_count );
		$content .= ob_get_clean();

		return $content;
	}

	/**
	 * Replace Shortcode with Custom
	 * Content for Edit Collection Item Page
	 * 
	 * Handles to display Collection Item Edit Page
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_collection_edit_page( $atts, $content, $coll_id ) {

		global $current_user;

		// Declare required variables
		$cl_get_collection_orderby = $cl_get_collection_order = $cl_get_collection_array = '';
		
		//Get all Messages
		$messages	= woo_cll_messages();

		//Get collection edit end point
		$woo_cll_edit_slug	= get_option( 'woo_cll_edit_collection_text' );
		$woo_cll_edit_slug	= trim( $woo_cll_edit_slug ) != '' ? $woo_cll_edit_slug : 'edit-collection';

		//Get current user Id
		$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

		// get collection author id
		$coll_authorid	= get_post_field( 'post_author', $coll_id );
		
		// Get Collection Item List by option
		$cl_sort_collection_item_by = get_option( 'woo_cll_sort_collection_item_by' );
		
		// Explode setting for getting 'Orderby' and 'Order' settings
		$cl_get_collection_array 	= !empty ( $cl_sort_collection_item_by ) ? explode( '-', $cl_sort_collection_item_by ) : '';
		
		if ( ! empty ( $cl_get_collection_array ) && is_array ( $cl_get_collection_array ) ) {
			$cl_get_collection_orderby 	= !empty ( $cl_get_collection_array[0] ) ? $cl_get_collection_array[0] : '';
			$cl_get_collection_order 	= !empty ( $cl_get_collection_array[1] ) ? strtoupper( $cl_get_collection_array[1] ) : '';
		}

		if( empty( $coll_id ) ) { //check if collection id empty then error message

			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['empty_coll_id'] ) ? esc_html( $messages['empty_coll_id'] ) : '';
			$content .= '</p></div>';

			return $content;
		}

		if ( empty( $user_ID ) && !woo_cll_is_users_list( $coll_id ) ) { // check if user is not logged in, then error message

			//Error content
			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['must_login'] ) ? esc_html( $messages['must_login'] ) : '';
			$content .= '</p></div>';
						
			return $content;
		}
		
		if( !woo_cll_user_can_update_collection($coll_id) ) {
			
			//Error content
			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['prevent_edit_access'] ) ? esc_html( $messages['prevent_edit_access'] ) : '';
			$content .= '</p></div>';

			return $content;
		}
		
		if ( $coll_authorid != $user_ID ) { // check if author not same, then error message
			
			//Error content
			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['prevent_edit_access'] ) ? esc_html( $messages['prevent_edit_access'] ) : '';
			$content .= '</p></div>';

			return $content;
		}
		
		//Get Post Data
		$result	= get_post( $coll_id );
		
		if( empty( $result ) ) {//If result not empty
			
			$content .= '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">';
			$content .= isset( $messages['coll_not_available'] ) ? esc_html( $messages['coll_not_available'] ) : '';
			$content .= '</p></div>';

			return $content;
		}

		//collection items argument
		$args = array(
						'author' 		=> $user_ID,
						'post_parent' 	=> $coll_id,
						'orderby'		=> !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date', // Set Orderby as of Global settings, 'date' if not set
						'order'			=> !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC', // Set order as of Global settings, 'DESC' if not set
				);

		//Get Collection Items
		$coll_items = $this->model->woo_cll_get_collection_items( $args );

		ob_start();
		do_action( 'woo_cll_edit_collection', $coll_items, $coll_id );
		$content .= ob_get_clean();

		return $content;
	}
	
	/**
	 * Replace Shortcode with Custom Content for Collection Listing
	 * 
	 * Handles to display Collection listing
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_collection_lists( $atts, $content, $woo_cll_user ) {
		
		global $current_user, $wp_query;
		
		// Declare required variables
		$cl_get_collection_orderby = $cl_get_collection_order = $cl_get_collection_array = '';

		//Get meta prefix
		$prefix = WOO_CLL_META_PREFIX;

		//Get login user ID
		$login_uid	= get_current_user_id();

		$per_page_count	=  woo_cll_get_collection_per_page_count();
		$args		= array();
		$user_ID	= '';

		//Get user endpoint
		$woo_cll_user_slug	= get_option( 'woo_cll_collection_author_text' );
		$woo_cll_user_slug	= trim( $woo_cll_user_slug ) != '' ? $woo_cll_user_slug : 'collection-author';
		
		// Get option for collection sorting
		$cl_get_collection_sort_by = get_option( 'woo_cll_sort_collection_by' );
		
		// Explode setting for getting 'Orderby' and 'Order' settings
		$cl_get_collection_array 	= !empty ( $cl_get_collection_sort_by ) ? explode( '-', $cl_get_collection_sort_by ) : '';
		
		if ( ! empty ( $cl_get_collection_array ) && is_array ( $cl_get_collection_array ) ) {
			$cl_get_collection_orderby 	= !empty ( $cl_get_collection_array[0] ) ? $cl_get_collection_array[0] : '';
			$cl_get_collection_order 	= !empty ( $cl_get_collection_array[1] ) ? strtoupper( $cl_get_collection_array[1] ) : '';
		}

		//Get all Messages
		$messages	= woo_cll_messages();

		//Get guest token
		$cl_token	= woo_cll_get_list_token();
		
		if( $woo_cll_user == 'guest' && !empty( $cl_token ) ) {

			//Get status
			$status	= ! is_user_logged_in() ? array( 'publish', 'private' ) : array( 'publish' );

			//Arguments for get guest collections
			$args	= array(
							'post_status'	=> $status,
							'meta_query'	=> array(
													array( 
														'key' 	=> $prefix.'cl_token', 
														'value' => $cl_token
														)
													)
						);

		} elseif ( !empty( $woo_cll_user ) ) {
			
			//Get user id
			$user_ID	= $this->model->woo_cll_get_userid_by_username( $woo_cll_user );
			
			if( empty( $user_ID ) ) {
				
				//Get User Not Available Message
				$user_not_avail_msg	= isset( $messages['user_not_available'] ) ? $messages['user_not_available'] : '';
				
				ob_start();
				echo '<div class="woo_cll_errors woo_cll_msgs"><p class="woo_cll_message">'.wp_kses_post( $user_not_avail_msg ).'</p></div>';
				$content .= ob_get_clean();
				
				return $content;
			}
		}

		if( !empty( $user_ID ) ) {

			//Get status
			$status	= $user_ID == $login_uid ? array( 'publish', 'private' ) : array( 'publish' );

			$args = array(
							'author' 		 => $user_ID,
							'post_status'	 => $status							
						);
		}

		if( empty( $user_ID ) && $woo_cll_user != 'guest' ) {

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
													)
						);
		}
		
		$args = apply_filters( 'woo_cll_collection_listing_args' , $args);

		$args['posts_per_page']	= $per_page_count;
		$args['paged']			= 1;
		$args['orderby']        = !empty( $cl_get_collection_orderby ) ? $cl_get_collection_orderby : 'date'; // Set Orderby as of Global settings, 'date' if not set
		$args['order']			= !empty( $cl_get_collection_order ) ? $cl_get_collection_order : 'DESC'; // Set order as of Global settings, 'DESC' if not set
		
		//Change order and order by if sorting, the nonce of the sort form is verified in woo_cll_get_requested_sort()
		woo_cll_apply_sort_to_query_args( $args, woo_cll_get_requested_sort() );

		//Get Collection of Page 1
		$collections	= $this->model->woo_cll_get_collections( $args );
		$all_coll_count = $this->model->last_found_posts;

		//Start Content Display
		ob_start();
		
		do_action( 'woo_cll_collection_listing', $collections, $user_ID, $all_coll_count );		
		
		$content .= ob_get_clean();
		
		return $content;
	}

	/**
	 * Replace Shortcode with Custom Content for Featured Collection Listing
	 * 
	 * Handles to display Featured Collection listing
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_featured_coll_lists( $atts, $content ) {

		//the text between the opening and closing shortcode tags is not used, the output
		//is built only from the plugin templates, which escape every value they print
		$content = '';
		global $current_user, $wp_query;

		if( is_singular() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) { //REST request: the block editor preview

			$atts = shortcode_atts( array(
				/* translators: %s: Collection label, plural */
				'fcolls_title' => sprintf( esc_html__( 'Featured %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
				'no_of_colls'  => '10',
			), $atts );

			//Sanitize the attributes. no_of_colls keeps -1 for "all"
			$atts['fcolls_title'] = sanitize_text_field( $atts['fcolls_title'] );
			$atts['no_of_colls']  = intval( $atts['no_of_colls'] );

			$prefix     = WOO_CLL_META_PREFIX;

			//Get current user Id
			$user_ID	= isset( $current_user->ID ) ? $current_user->ID : '';

			//argument for get featured collections	
			$args = array(
							'posts_per_page'=> $atts['no_of_colls'],
							'orderby'		=> 'post_date',
							'order'			=> 'DESC',
							'meta_query'	=> array(
														array( 
															'key' => $prefix.'featured_coll',
															'value' => 'yes'
															)
													)
						);

			//Get Collection data
			$collections	= $this->model->woo_cll_get_collections( $args );

			ob_start();
			do_action( 'woo_cll_featured_collection_listing', $collections, $user_ID, $atts['fcolls_title'] );
			$content .= ob_get_clean();
		}
		
		return $content;
	}
	
	/**
	 * Add To Collection Button Shortcode
	 * 
	 * Handle to display add to collection button using shortcode
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_add_to_collection_button_shortcode( $atts, $content ) {

		//the text between the opening and closing shortcode tags is not used, the output
		//is built only from the plugin templates, which escape every value they print
		$content = '';
		
		global $post;
		
		$atts = shortcode_atts( array(
			'id'   => isset( $post->ID ) ? $post->ID : 0,
			'text' => '',
			'icon' => '',
			'type' => '',
		), $atts );

		//Sanitize the attributes. The icon is a list of classes ( e.g. "fa fa-star" ),
		//so each class is sanitized on its own and the spaces between them are kept
		$atts['id']   = absint( $atts['id'] );
		$atts['text'] = sanitize_text_field( $atts['text'] );
		$atts['icon'] = implode( ' ', array_filter( array_map( 'sanitize_html_class', preg_split( '/\s+/', (string) $atts['icon'] ) ) ) );
		$atts['type'] = sanitize_key( $atts['type'] );

		//set arguments
		$shortcode_args	= array( 'product_id' => $atts['id'] );
		
		// Get button class based on option
		if( $atts['type'] === 'default' ) {
			$button_class = (is_single()) ? 'alt button' : 'button';
		} else if( $atts['type'] === 'button' ) {
			$button_class = 'woocl-button';
		}
		$shortcode_args['button_class'] = ( isset( $button_class ) ) ? $button_class : '';

		if( ! empty( $atts['text'] ) ) { //if text is not empty
			$shortcode_args['add_to_coll_btn'] = $atts['text'];
		}
		
		if( ! empty( $atts['icon'] ) ) { //if icon is not empty
			$shortcode_args['add_to_coll_btnicon'] = $atts['icon'];
		}
		
		$shortcode_args['shortcode']	= true;
		
		$shortcode_args	= apply_filters( 'woo_cll_add_to_collection_shortcode', $shortcode_args, $atts['id'] );

		
		wp_enqueue_style( 'woo-cll-coll-dropdown' ); // Enqueue  dropdown style
		wp_enqueue_style( 'woo-cll-popup' );
		wp_enqueue_style( 'woo-cll-font-awesome' ); // Enqueue font awesome Icons styles
		wp_enqueue_script( 'woo-cll-popup-script' ); // Enqueue script on for add to collection popup
		wp_enqueue_script( 'woo-cll-dropdown-script' ); // Enqueue script on for dropdown
		wp_enqueue_script( 'woo-cll-variation-script' );
		
		ob_start();
		woo_cll_add_to_collection_button ( $shortcode_args );
		$content .= ob_get_clean();
		
		return $content;
	}
	
	/**
	 * My Collection Shortcode
	 * 
	 * Handles to my collection shortcode
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.2
	 */
	public function woo_cll_my_collections_shortcode( $atts, $content ) {

		//the text between the opening and closing shortcode tags is not used, the output
		//is built only from the plugin templates, which escape every value they print
		$content = '';
		
		$atts = shortcode_atts( array(
			'collection_title' => '',
			'show_count'       => 'false',
			'enable_see_all'   => 'false',
			'user_id'          => '',
		), $atts, 'woo_cll_my_collections' );

		//Sanitize the attributes. show_count and enable_see_all are compared with
		//the string 'true' later on, while the block passes real booleans, so both
		//are turned into 'true' / 'false'. An empty user_id keeps its meaning.
		$atts['collection_title'] = sanitize_text_field( $atts['collection_title'] );
		$atts['show_count']       = woo_cll_validate_boolean( $atts['show_count'] ) ? 'true' : 'false';
		$atts['enable_see_all']   = woo_cll_validate_boolean( $atts['enable_see_all'] ) ? 'true' : 'false';
		$atts['user_id']          = ( '' === $atts['user_id'] || null === $atts['user_id'] ) ? '' : absint( $atts['user_id'] );

		// Defaults collection argument
		$defaults	= apply_filters( 'woo_cll_my_collections_shortcode_defaults', 
							array(
									'collection_title'	=> $atts['collection_title'],
									'per_page'			=> '',
									'show_count'		=> $atts['show_count'],
									'enable_see_all' 	=> $atts['enable_see_all'],
									'user_id'	 	 	=> $atts['user_id'],
								)
							);

		
		// display my recent collections
		ob_start();
		woo_cll_my_collections( $defaults );
		$content .= ob_get_clean();
		
		return apply_filters( 'woo_cll_my_collections_shortcode_content', $content, $atts );
	}
	
	/**
	 * Adding Hooks
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function add_hooks() {
		
		//replace shortcodes with custom content or HTML for Collection Listing
		add_shortcode( 'woo_cll_collections', array( $this, 'woo_cll_collection_shortcode') );
		
		//replace shortcodes with custom content or HTML for Featured Collection Listing
		add_shortcode( 'woo_cll_featured_collections', array( $this, 'woo_cll_featured_coll_lists' ) );
		
		//replace shortcodes with add to collection button
		add_shortcode( 'woo_cll_add_to_collection', array( $this, 'woo_cll_add_to_collection_button_shortcode' ) );
		
		//replace shortcodes with user's collection
		add_shortcode( 'woo_cll_my_collections', array( $this, 'woo_cll_my_collections_shortcode' ) );
	}
}
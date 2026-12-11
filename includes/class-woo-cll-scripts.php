<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Scripts Class
 * 
 * Handles adding scripts functionality to the admin pages
 * as well as the front pages.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
class Woo_Cll_Scripts {
	
	public $model;
	
	public function __construct() {
		global $woo_cll_model;
		$this->model	= $woo_cll_model;
	}

	/**
	 * Enqueuing woocommerce Scripts & Style
	 * 
	 * Loads the required script edit page in the WordPress admin section.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_woocommerce_style_scripts( $hook_suffix ) {
		
		//Get woocommerce script & style path
		$assets_path  = str_replace( array( 'http:', 'https:' ), '', WC()->plugin_url() ) . '/assets/';
		
		wp_enqueue_script( 'wc-enhanced-select' );
		wp_enqueue_style( 'select2', $assets_path . 'css/select2.css', array(), WC_VERSION );
	}
	
	/**
	 * Enqueue style for meta box page
	 * 
	 * Handles style which is enqueue in collections post type
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_metabox_styles( $hook ) {
		
		global $post_type;
	
		if( $post_type == WOO_CLL_POST_TYPE_COLL ) {
			
			// Register Meta Box Style
			wp_register_style( 'woo-cll-meta-box', WOO_CLL_META_URL. '/css/meta-box.css', array(), WOO_CLL_LIB_VER );

			// Enqueue Meta Box Style
			wp_enqueue_style( 'woo-cll-meta-box' );
		}
	}
	
	/**
	 * Enqueue Styles for public
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_public_style() {
		
		global $post;

		//Get post content if exist
		$post_id = isset( $post->ID ) ? $post->ID : '';
		$post_content = isset( $post->post_content ) ? $post->post_content : '';

		if( woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {// add css for only collection page

			$this->woo_cll_wp_register_style( 'woo-cll-collection-listing', '', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-collection-listing' ); // Enqueue Collection Listing style

			$this->woo_cll_wp_register_style( 'woo-cll-item-listing', '', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-item-listing' ); // Enqueue Item listing style

			$this->woo_cll_wp_register_style( 'woo-cll-collection-edit', '', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-collection-edit' ); // Enqueue collection edit style

			$this->woo_cll_wp_register_style( 'woo-cll-email-share', '', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-email-share' ); // Enqueue email share style
		}

		if( has_shortcode( $post_content, 'woo_cll_featured_collections' ) ) {// add css for only featured collection page

			$this->woo_cll_wp_register_style( 'woo-cll-featured-collections', '', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-featured-collections' ); // Enqueue featured collection listing style
		}
	}
	
	/**
	 * Enqueue Styles for all kind of Popup
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_popup_style() {
		
		global $post;
		
		//Get post content if exist
		$post_id = isset( $post->ID ) ? $post->ID : '';
		$post_content = isset( $post->post_content ) ? $post->post_content : '';

		if ( ! woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {
			return;
		}
		
		$this->woo_cll_wp_register_style( 'woo-cll-popup', '', array(), WOO_CLL_LIB_VER );
		$this->woo_cll_wp_register_style( 'font-awesome.min', 'font-awesome/css/', array(), WOO_CLL_LIB_VER ); 

		wp_enqueue_style( 'woo-cll-popup' );
		wp_enqueue_style( 'woo-cll-font-awesome' ); // Enqueue font awesome Icons styles
		 
	}
	
	/**
	 * Enqueue Style for Collection Dropdown list
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_coll_dropdown_styles() {
		
		global $post;
		
		//Get post content if exist
		$post_id = isset( $post->ID ) ? $post->ID : '';
		$post_content = isset( $post->post_content ) ? $post->post_content : '';

		if ( ! woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {
			return;
		}
		
		$this->woo_cll_wp_register_style( 'woo-cll-coll-dropdown', '', array(), WOO_CLL_LIB_VER );
		wp_enqueue_style( 'woo-cll-coll-dropdown' ); // Enqueue  dropdown style 
	}
	
	/**
	 * Enqueue Script for all kind of Popup and collection listing
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_public_scripts() {
		
		global $post, $wp_query;

		//Get all Messages
		$messages	= woo_cll_messages();
		
		//Get post content if exist
		$post_id = isset( $post->ID ) ? $post->ID : '';
		$post_content = isset( $post->post_content ) ? $post->post_content : '';

		if ( ! woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {
			return;
		}
		
		wp_register_script( 'woo-cll-popup-script', WOO_CLL_URL. 'includes/js/woo-cll-popup.js', array('jquery' ), WOO_CLL_LIB_VER, true );
		
		//localize script to pass some variable to javascript file from php file
		//pass ajax url to access wordpress ajax file at front side
		wp_localize_script( 'woo-cll-popup-script','Woo_cll_Ajax',array_merge( array(
		'ajaxurl' 				=> admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
		/* translators: %s: Collection label, singular */
		'coll_title_hint' 		=> sprintf( esc_html__("Give your %s title.", "doket-collections-wishlist-for-woocommerce"), woo_cll_get_label_singular() ),
		'coll_empty_error' 		=> isset( $messages['coll_empty_error'] ) 		? $messages['coll_empty_error'] 	: '',
		'coll_selection_error' 	=> isset( $messages['coll_selection_error'] ) 	? $messages['coll_selection_error'] : '',
		'email_error' 			=> isset( $messages['email_error'] ) 			? $messages['email_error'] 			: '',
		'email_valid_error' 	=> isset( $messages['email_valid_error'] ) 		? $messages['email_valid_error'] 	: '',
		'email_fri_error' 		=> isset( $messages['email_fri_error'] ) 		? $messages['email_fri_error'] 		: '',
		'email_fri_valid_error' => isset( $messages['email_fri_valid_error'] ) 	? $messages['email_fri_valid_error']: '',
		'email_fri_max_error'	=> isset( $messages['email_fri_max_error'] ) 	? $messages['email_fri_max_error'] 	: '',
		'email_max_recipients'	=> woo_cll_get_share_email_max_recipients(),
		'add_cart_success' 		=> isset( $messages['add_cart_success'] ) 		? $messages['add_cart_success'] 	: '',
		'must_choose_product_option' 	=> isset( $messages['must_choose_product_option'] ) 		? $messages['must_choose_product_option'] 	: ''
	), woo_cll_get_popup_script_nonces() ));
		
		// register script for dropdown
		wp_register_script( 'woo-cll-dropdown-script', WOO_CLL_URL. 'includes/js/jquery.selectric.min.js', array('jquery' ), WOO_CLL_LIB_VER, true );
	  	wp_enqueue_script( 'woo-cll-popup-script' ); // Enqueue script on for add to collection popup
		wp_enqueue_script( 'woo-cll-dropdown-script' ); // Enqueue script on for dropdown

		if( woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {// add Js for collection page

			wp_register_script( 'woo-cll-ajax-listing', WOO_CLL_URL. 'includes/js/woo-cll-ajax-listing.js', array('jquery' ), WOO_CLL_LIB_VER, true );
			wp_enqueue_script( 'woo-cll-ajax-listing' ); //enqueue ajax listing script
			wp_register_script( 'woo-cll-public-script', WOO_CLL_URL. 'includes/js/woo-cll-public.js', array('jquery' ), WOO_CLL_LIB_VER, true );
			
			//localize script to pass some variable to javascript file from php file
			//pass ajax url to access wordpress ajax file at front side for public
			wp_localize_script( 'woo-cll-public-script','Woo_cll_Public_Ajax',array_merge( array(
				'ajaxurl' 			=> admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
				'no_more_coll' 		=> isset( $messages['no_more_coll'] ) 		? $messages['no_more_coll'] 		: '',
				'no_more_coll_item'	=> isset( $messages['no_more_coll_item'] ) 	? $messages['no_more_coll_item']	: '',
			), woo_cll_get_public_script_nonces() ) );
			wp_enqueue_script( 'woo-cll-public-script' ); //enqueue public script for item & edit item listing
		}
		
		wp_register_script( 'woo-cll-variation-script', WOO_CLL_URL. 'includes/js/woo-cll-variation.js', array('jquery' ), WOO_CLL_LIB_VER, true );
		wp_enqueue_script( 'woo-cll-variation-script' ); // Enqueue script on for variation product
		  
	}
	
	/**
	 * Enqueue Script for Social Share
	 * 
 	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_social_share_scripts() {
		
		global $post;

		$post_id      = isset( $post->ID ) ? $post->ID : '';
		$post_content = isset( $post->post_content ) ? $post->post_content : '';

		if ( ! woo_cll_needs_frontend_assets( $post_id, $post_content ) ) {
			return;
		}

		//nothing to load when every share destination is turned off
		if( ! woo_cll_get_enabled_social_networks() ) {
			return;
		}

		//styles of the share bar, loaded wherever the buttons are rendered
		$this->woo_cll_wp_register_style( 'woo-cll-social-share', '', array(), WOO_CLL_LIB_VER );
		wp_enqueue_style( 'woo-cll-social-share' );

		/**
		 * The share buttons are plain links to the share endpoint of each
		 * network, so no third party SDK is loaded. This script only handles
		 * the popup windows and the copy link button.
		 */
		wp_register_script( 'woo-cll-social-share', WOO_CLL_URL . 'includes/js/woo-cll-social-share.js', array( 'jquery' ), WOO_CLL_LIB_VER, true );

		wp_localize_script( 'woo-cll-social-share', 'Woo_cll_Social', array(
			'copied'			=> esc_html__( 'Link copied!', 'doket-collections-wishlist-for-woocommerce' ),
			'copy_failed'		=> esc_html__( 'Press Ctrl+C to copy', 'doket-collections-wishlist-for-woocommerce' ),
		) );

		wp_enqueue_script( 'woo-cll-social-share' );
	}
	
	/**
	 * Display button in post / page container
	 * 
	 * Handles to display button in post / page container
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_shortcode_display_button( $buttons ) {
		
		array_push( $buttons, "|", "woo_cll_coll_shortcodes" );
		return $buttons;
	}
	
	/**
	 * Include js for add button in post / page container
	 * 
	 * Handles to include js for add button in post / page container
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_shortcode_button( $plugin_array ) {
		
		wp_enqueue_script( 'tinymce' );
		
		$plugin_array['woo_cll_coll_shortcodes'] = WOO_CLL_URL . 'includes/js/woo-cll-shortcodes.js';
		return $plugin_array;
	}
	
	/**
	 * Display button in post / page container
	 * 
	 * Handles to display button in post / page container
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_add_shortcode_button() {
		
		if( current_user_can( 'manage_options' ) || current_user_can( 'edit_posts' ) ) {
			add_filter( 'mce_external_plugins', array( $this, 'woo_cll_shortcode_button' ) );
   			add_filter( 'mce_buttons', array( $this, 'woo_cll_shortcode_display_button' ) );
		}
	}
	
	/**
	 * Enqueuing Styles for backend
	 * 
	 * Loads the required stylesheets for backend
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_admin_styles( $hook_suffix ) {
		
		global $post_type;

		$pages_hook_suffix = array( 'post.php', 'post-new.php', 'woocommerce_page_wc-settings' );

		$pages = array('edit.php');

		if( in_array( $hook_suffix, $pages_hook_suffix ) ) {//Check pages when you needed

			// loads the required styles for the plugin settings page
			wp_register_style( 'woo-cll-admin', WOO_CLL_URL . 'includes/css/woo-cll-admin.css', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-admin' );

		}

		if( in_array( $hook_suffix, $pages ) && $post_type == WOO_CLL_POST_TYPE_COLL ) { //WordPress sets the $post_type global on the posts list screen
			
			wp_register_style( 'woo-cll-iphone-btn', WOO_CLL_URL.'includes/css/woo-cll-iphone-check-btn.css', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-iphone-btn' );
		}
	}
	
	/**
	 * Enqueuing Scripts
	 * 
	 * Loads the required script edit page in the WordPress admin section.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_admin_scripts( $hook_suffix ) {
		
		global $post_type, $wp_query;
	
		//Get all Messages
		$messages	= woo_cll_messages();
		
		$pages = array( 'edit.php' );
		
		if( $post_type == WOO_CLL_POST_TYPE_COLL ) {

			wp_register_script( 'woo-cll-admin-script', WOO_CLL_URL. 'includes/js/woo-cll-admin.js', array('jquery', 'jquery-ui-sortable' ), WOO_CLL_LIB_VER, false );
			wp_localize_script( 'woo-cll-admin-script','Woo_cll_Admin_Ajax',array_merge( array(
						'ajaxurl' 			=> admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
						'no_item_found' 	=> isset( $messages['no_item_found'] ) 		? $messages['no_item_found'] 	: '',
						'confirm_delete' 	=> isset( $messages['confirm_delete'] ) 	? $messages['confirm_delete'] 	: '',
						'product_unselect' 	=> isset( $messages['product_unselect'] ) 	? $messages['product_unselect'] 	: '',
						'add_product_success' 	=> isset( $messages['add_product_success'] ) 	? $messages['add_product_success'] 	: '',
					), woo_cll_get_admin_script_nonces() ) );
			wp_enqueue_script( 'woo-cll-admin-script' ); // Enqueue script on for variation product
		}
		
		if( in_array( $hook_suffix, $pages ) && $post_type == WOO_CLL_POST_TYPE_COLL ) { //WordPress sets the $post_type global on the posts list screen

			// Collection sorting - only when sorting by menu order on the collections listing page
			if ( current_user_can( 'edit_others_pages' ) && isset( $wp_query->query['orderby'] ) && $wp_query->query['orderby'] == 'menu_order title' ) {
				wp_register_script( 'woo-cll-collection-ordering', WOO_CLL_URL . 'includes/js/collection-ordering.js', array( 'jquery', 'jquery-ui-sortable' ), WOO_CLL_LIB_VER, true );
				wp_localize_script( 'woo-cll-collection-ordering', 'Woo_cll_Ordering_Ajax', array(
					'ajaxurl'               => admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
					'woo_cll_ordering_nonce' => wp_create_nonce( 'woo_cll_collection_ordering' ),
				) );
				wp_enqueue_script( 'woo-cll-collection-ordering' );
			}

			wp_register_script( 'woo-cll-iphone-check-scripts', WOO_CLL_URL . 'includes/js/woo-cll-iphone-check-btn.js', array( 'jquery' ), WOO_CLL_LIB_VER, false );
			wp_enqueue_script( 'woo-cll-iphone-check-scripts' );
			
			// Registring admin script
			wp_register_script( 'woo-cll-iphone-call-scripts', WOO_CLL_URL.'includes/js/woo-cll-iphone-call.js', array( 'woo-cll-iphone-check-scripts' ), WOO_CLL_LIB_VER, false );
			wp_localize_script( 'woo-cll-iphone-call-scripts', 'Woo_cll_Featured_Ajax', 
				array(
					'ajaxurl'       => admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
					'featured_nonce' => wp_create_nonce( 'woo_cll_featured' ),
			) );
			wp_enqueue_script( 'woo-cll-iphone-call-scripts' );
		}

	}
	
	/**
	 * Woocl Register Css
	 * 
	 * Adding proper hoocks for the scripts.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function woo_cll_wp_register_style( $handle, $sub_dir_path = '', $deps = array(), $ver = false, $media = 'all' ) {

		//get woocommerce folder name
		$woocommerce_folder	= WC()->template_path();

		// woocommerce collection folder name
		$templates_dir_name	= WOO_CLL_BASENAME;

		//get style sheet path from child theme
		$child_theme_style_sheet	= trailingslashit( get_stylesheet_directory() ) . $woocommerce_folder . $templates_dir_name . '/css/' . $sub_dir_path . $handle . '.css';
		//get style sheet path from main theme
		$parent_theme_style_sheet	= trailingslashit( get_template_directory() ) . $woocommerce_folder . $templates_dir_name . '/css/' . $handle . $sub_dir_path . '.css';
		//get style sheet path from plugin
		$plugin_style_sheet			= trailingslashit( WOO_CLL_DIR . '/includes/templates/css' ) . $handle . $sub_dir_path . '.css';

		//default css URL ( From Plugin )
		$css_url	= WOO_CLL_URL . 'includes/templates/css/' . $sub_dir_path . $handle . '.css';

		if( file_exists( $child_theme_style_sheet ) ) { //overwrite from child theme
			$css_url	= trailingslashit( get_stylesheet_directory_uri() ) . $woocommerce_folder . $templates_dir_name . '/css/' . $sub_dir_path . $handle . '.css';
		} elseif( file_exists( $parent_theme_style_sheet ) ) {//overwrite from main theme
			$css_url	= trailingslashit( get_template_directory_uri() ) . $woocommerce_folder . $templates_dir_name . '/css/' . $sub_dir_path . $handle . '.css';
		}

		//add filter support to modify css path
		$css_url	= apply_filters( 'woo_cll_wp_register_style_url', $css_url, $handle, $sub_dir_path );

		$handle = str_replace('.min', '', $handle);

		//the bundled Font Awesome gets its own handle, so it cannot clash with a theme or another plugin
		if( 'font-awesome' === $handle ) {
			$handle = 'woo-cll-font-awesome';
		}
		//register scripts
		wp_register_style( $handle, $css_url, $deps, $ver, $media );
	}
	
	public function woo_cll_admin_sett_scripts ( $hook_suffix ) {
		
		global $woocommerce;

		if ( $hook_suffix == 'woocommerce_page_wc-settings' ) {

			//js directory url
			$js_dir = $woocommerce->plugin_url() . '/assets/js/';
			
			// Use minified libraries if SCRIPT_DEBUG is turned off
			$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

			// Select2
			wp_register_script( 'select2', $js_dir . 'select2/select2'.$suffix . '.js', array( 'jquery' ), '3.5.2', false );
			wp_register_script( 'wc-enhanced-select', $woocommerce->plugin_url() . '/assets/js/admin/wc-enhanced-select' . $suffix . '.js', array( 'jquery', 'select2' ), WC_VERSION, false );
			wp_enqueue_script( 'wc-enhanced-select' );
			
			// Register admin settings script
			wp_register_script( 'woo-cll-admin-sett-scripts', WOO_CLL_URL . 'includes/js/woo-cll-admin-sett.js', array( 'jquery', 'wc-enhanced-select' ), WOO_CLL_LIB_VER, false );
			wp_localize_script( 'woo-cll-admin-sett-scripts','Woo_cll_Admin_Sett_Ajax',array_merge( array(
						'ajaxurl' 			=> admin_url( 'admin-ajax.php', ( is_ssl() ? 'https' : 'http' ) ),
					), woo_cll_get_admin_sett_script_nonces() ) );
			wp_enqueue_script( 'woo-cll-admin-sett-scripts' );
		}

	}
	
	public function woo_cll_admin_sett_styles ( $hook_suffix ) {
		
		global $woocommerce, $current_section;

		if ( $hook_suffix == 'woocommerce_page_wc-settings' ) {

			//css directory url
			$css_dir = $woocommerce->plugin_url() . '/assets/css/';
			
			// Admin styles for WC pages only
			wp_enqueue_style( 'woocommerce_admin_styles' );
				
			wp_register_style( 'select2', $css_dir . 'select2.css', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'select2' );
		}

		//Check if collection admin display settings
		if ( $hook_suffix == 'woocommerce_page_wc-settings' && $current_section == 'woo_cll_display_settings' ) { //WooCommerce sets the $current_section global on its settings page

			//Register font awesome icon and enqueue
			$this->woo_cll_wp_register_style( 'font-awesome.min', 'font-awesome/css/', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-font-awesome' );
		}


		wp_register_style( 'woo-cll-admin-common', WOO_CLL_URL . '/includes/css/woo-cll-admin-common.css', array(), WOO_CLL_LIB_VER );
			wp_enqueue_style( 'woo-cll-admin-common' );


	}


	
	/**
	 * Adding Hooks
	 * 
	 * Adding proper hoocks for the scripts.
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.0.0
	 */
	public function add_hooks() {
		
		if( woo_cll_is_edit_page() ) {
			
			//add action for enqueue woocommerce script
			add_action( 'admin_enqueue_scripts', array( $this, 'woo_cll_woocommerce_style_scripts' ), 100 );

			//add styles for new and edit post
			add_action( 'admin_enqueue_scripts', array( $this, 'woo_cll_metabox_styles' ) );
		}
		//style for public
		add_action( 'wp_enqueue_scripts', array( $this, 'woo_cll_public_style' ) );
		
		//style for popup
		add_action( 'wp_enqueue_scripts', array( $this, 'woo_cll_popup_style' ) );
		
		//style for Dropdown
		add_action( 'wp_enqueue_scripts', array( $this, 'woo_cll_coll_dropdown_styles' ) );
		
		//script for popup
		add_action( 'wp_enqueue_scripts', array( $this, 'woo_cll_public_scripts' ) );
		
		//script for Social Share
		add_action( 'wp_enqueue_scripts', array( $this, 'woo_cll_social_share_scripts' ) );

		// add filters for add button in post / page container
		add_action( 'admin_init', array( $this, 'woo_cll_add_shortcode_button' ) );
		
		// for shortcode popup css
		add_action( 'admin_enqueue_scripts', array( $this,'woo_cll_admin_styles' ) );
		
		// for admin js
		add_action( 'admin_enqueue_scripts', array( $this,'woo_cll_admin_scripts' ), 100 );
		
		// for admin settings js
		add_action( 'admin_enqueue_scripts', array( $this,'woo_cll_admin_sett_scripts' ), 100 );
		
		// for admin settings styles
		add_action( 'admin_enqueue_scripts', array( $this,'woo_cll_admin_sett_styles' ), 100 );


	}
}
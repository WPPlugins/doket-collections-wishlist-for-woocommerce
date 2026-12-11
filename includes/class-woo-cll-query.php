<?php

// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Contains the query functions for WooCommerce Collection which alter the front-end post queries and loops.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
if ( ! class_exists( 'Woo_Cll_Query' ) ) {
	
	/**
	 * Woo_Cll_Query Class
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	class Woo_Cll_Query {
		
		public $query_vars = array();
		
		/**
		 * Constructor for the query class.
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function __construct() {
			
			//initialize query variable
			$this->woo_cll_init_query_vars();
		}
		
		/**
		 * Init query vars by loading options.
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function woo_cll_init_query_vars() {

			//Get collection view page end point
			$woo_cll_view_slug	= woo_cll_get_slug( 'view' );
			
			//Get collection edit end point
			$woo_cll_edit_slug	= woo_cll_get_slug( 'edit' );
			
			//Get user endpoint
			$woo_cll_user_slug	= woo_cll_get_slug( 'author' );
			
			//Query vars to add to WP
			$this->query_vars	= apply_filters( 'woo_cll_endpoints_query_args', array(
															'view-collection'	=> $woo_cll_view_slug,
															'edit-collection'	=> $woo_cll_edit_slug,
															'collection-author'	=> $woo_cll_user_slug
														)
											);
		}
		
		/**
		 * Add endpoints for query vars
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function woo_cll_add_endpoints() {
			
			foreach ( $this->query_vars as $key => $var ) {
				add_rewrite_endpoint( $var, EP_ROOT | EP_PAGES );
			}
			
			//Flush rewrite rules when the endpoint slugs have changed
			$this->woo_cll_maybe_flush_rewrite_rules();
		}
		
		/**
		 * Maybe Flush Rewrite Rules
		 * 
		 * The rewrite rules WordPress routes with are cached in the
		 * rewrite_rules option and only rebuilt on flush. When an endpoint
		 * slug changes (or was saved empty by an older version) the cached
		 * rules go stale and the endpoint 404s until permalinks are re-saved
		 * by hand. Compare a signature of the current slugs against the last
		 * flushed one and re-flush ourselves when they differ.
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.7.2
		 */
		public function woo_cll_maybe_flush_rewrite_rules() {
			
			//Build signature of the endpoint slugs currently in use
			$signature	= md5( wp_json_encode( $this->query_vars ) );
			
			//Get signature of the slugs the rules were last flushed for
			$flushed	= get_option( 'woo_cll_endpoints_signature' );
			
			if( $flushed === $signature ) { //check the endpoint slugs are unchanged
				return;
			}
			
			//Soft flush, endpoints only affect the rewrite_rules option and not .htaccess
			flush_rewrite_rules( false );
			
			update_option( 'woo_cll_endpoints_signature', $signature );
		}
		
		/**
		 * woo_cll_add_query_vars function.
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function woo_cll_add_query_vars( $vars = array() ) {
			
			foreach ( $this->query_vars as $key => $var ) {
				$vars[] = $key;
			}

			//sort option of the collection lists, WordPress reads it from the URL ( ?woo_cll_sort= )
			$vars[] = 'woo_cll_sort';

			return $vars;
		}
		
		/**
		 * Parse the request and look for query vars - endpoints may not be supported
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function woo_cll_parse_request() {
			
			global $wp;
			
			// Map query vars to their keys, or get them if endpoints are not supported
			foreach ( $this->query_vars as $key => $var ) {
				
				//the endpoints are registered query vars, so WordPress has already read their value from the URL ( pretty and plain permalinks )
				if ( isset( $wp->query_vars[ $var ] ) ) {
					$wp->query_vars[ $key ] = is_scalar( $wp->query_vars[ $var ] ) ? sanitize_text_field( (string) $wp->query_vars[ $var ] ) : '';
				}
			}
		}
		
		/**
		 * Adding Hooks
		 * 
		 * @package WPWeb WooCommerce Collections
		 * @since 1.0.0
		 */
		public function add_hooks() {
			
			//call to add_endpoints for rewriting query vars end points
			add_action( 'init', array( $this, 'woo_cll_add_endpoints' ) );
			
			if ( ! is_admin() ) {
				
				//call to woo_cll_add_query_vars for adding quert vars
				add_filter( 'query_vars', array( $this, 'woo_cll_add_query_vars'), 0 );
				
				// call to woo_cll_parse_request for mapping query var to their keys
				add_action( 'parse_request', array( $this, 'woo_cll_parse_request'), 0 );
			}
		}
	}
}
<?php
/**
 * Plugin Name: Doket - Collections Wishlist for WooCommerce
 * Plugin URI: https://www.wpwebelite.com/product/docket-woocommerce-collections-wishlist-watchlist/
 * Description: Doket - Collections Wishlist for WooCommerce gives your customers the ability to gather and share products they like, want or recommend.
 * Version: 1.0.0
 * Author: WPWeb
 * Author URI: https://wpwebelite.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: doket-collections-wishlist-for-woocommerce
 * Domain Path: /languages
 * Requires Plugins: woocommerce
 *
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * WC tested up to: 11.3.2
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @category Core
 * @author WPWeb
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Basic plugin definitions
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
if( !defined( 'WOO_CLL_LIB_VER' ) ) {
	define( 'WOO_CLL_LIB_VER', '1.0.0' );
}
if( !defined( 'WOO_CLL_DIR' ) ) {
	define( 'WOO_CLL_DIR', dirname( __FILE__ ) );
}
if( !defined( 'WOO_CLL_URL' ) ) {
	define( 'WOO_CLL_URL', plugin_dir_url( __FILE__ ) );
}
if( !defined( 'WOO_CLL_IMG_URL' ) ) {
	define( 'WOO_CLL_IMG_URL', WOO_CLL_URL . 'includes/images' );
}
if( !defined( 'WOO_CLL_META_DIR' ) ) {
	define( 'WOO_CLL_META_DIR', WOO_CLL_DIR . '/includes/meta-boxes' );
}
if( !defined( 'WOO_CLL_META_URL' ) ) {
	define( 'WOO_CLL_META_URL', WOO_CLL_URL . 'includes/meta-boxes' );
}
if( !defined( 'WOO_CLL_ADMIN' ) ) {
	define( 'WOO_CLL_ADMIN', WOO_CLL_DIR . '/includes/admin' );
}
if( !defined( 'WOO_CLL_BLOCK_DIR' ) ) {
	define( 'WOO_CLL_BLOCK_DIR', WOO_CLL_DIR . '/includes/blocks/' );
}
if( !defined( 'WOO_CLL_BLOCK_URL' ) ) {
	define( 'WOO_CLL_BLOCK_URL', WOO_CLL_URL . 'includes/blocks/' );
}
if( !defined( 'WOO_CLL_POST_TYPE_COLL' ) ) {
	define( 'WOO_CLL_POST_TYPE_COLL', 'woo_cll_collections' );
}
if( !defined( 'WOO_CLL_POST_TYPE_COLLITEMS' ) ) {
	define( 'WOO_CLL_POST_TYPE_COLLITEMS', 'woo_cll_coll_item' );
}
if( !defined( 'WOO_CLL_PRODUCT_POSTTYPE' ) ) {
	define( 'WOO_CLL_PRODUCT_POSTTYPE', 'product' );
}
if( !defined( 'WOO_CLL_META_PREFIX' ) ) {
	define( 'WOO_CLL_META_PREFIX', '_woo_cll_' );
}
if( !defined( 'WOO_CLL_BASENAME' ) ) {
	//Hardcoded, not derived from the folder name, so theme template
	//overrides do not depend on the name of the plugin folder
	define( 'WOO_CLL_BASENAME', 'woocommerce-collections' );
}
if( !defined( 'WOO_CLL_MAIN_MENU_NAME' ) ) {
	define( 'WOO_CLL_MAIN_MENU_NAME', 'woocommerce' );
}
if( !defined( 'WOO_CLL_POST_PER_PAGE' ) ) {
	define( 'WOO_CLL_POST_PER_PAGE', 10 );
}
if( !defined( 'WOO_CLL_NUM_COL_COLL_LIST' ) ) {
	define( 'WOO_CLL_NUM_COL_COLL_LIST', 3 );
}
if( !defined( 'WOO_CLL_NO_OF_MY_COLLECTION_ITEMS' ) ) {
	define( 'WOO_CLL_NO_OF_MY_COLLECTION_ITEMS', 3 );
}
if( !defined( 'WOO_CLL_DEFAULT_VIEW' ) ) {
	define( 'WOO_CLL_DEFAULT_VIEW', 'view-collection' );
}
if( !defined( 'WOO_CLL_DEFAULT_EDIT' ) ) {
	define( 'WOO_CLL_DEFAULT_EDIT', 'edit-collection' );
}
if( !defined( 'WOO_CLL_DEFAULT_AUTHOR' ) ) {
	define( 'WOO_CLL_DEFAULT_AUTHOR', 'collection-author' );
}

//Include functions file
require_once( WOO_CLL_DIR . '/includes/woo-cll-misc-functions.php' );

//Include social share functions file
require_once( WOO_CLL_DIR . '/includes/woo-cll-social-functions.php' );

//Post type registration
require_once( WOO_CLL_DIR . '/includes/woo-cll-post-types.php' );

global $woo_cll_query;

//Query class, owns the front end endpoints
require_once( WOO_CLL_DIR . '/includes/class-woo-cll-query.php' );
$woo_cll_query = new Woo_Cll_Query();
$woo_cll_query->add_hooks();

/**
 * Activation Hook
 *
 * Register plugin activation and deactivation hooks.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
register_activation_hook( __FILE__, 'woo_cll_install' );
register_deactivation_hook( __FILE__, 'woo_cll_uninstall' );

/**
 * Plugin Setup (On Activation)
 *
 * Does the initial setup,
 * sets default values for the plugin options.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_install() {

	global $woo_cll_query;

	//Register post type
	woo_cll_register_post_types();

	//Add endpoints to query vars, must happen before the rewrite flush
	$woo_cll_query->woo_cll_add_endpoints();

	//Need to call when custom post type is being used in plugin
	flush_rewrite_rules();

	//Get option for when plugin is activating first time
	$woo_cll_set_option = get_option( 'woo_cll_set_option' );

	if( empty( $woo_cll_set_option ) ) {

		//Update default options
		woo_cll_default_settings();

		//Mark the option set up as done
		update_option( 'woo_cll_set_option', '1.0' );
	}
}

/**
 * Plugin Setup (On Deactivation)
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_uninstall() {

	//Need to call when custom post type is being used in plugin
	flush_rewrite_rules();
}

/**
 * Check If Current Screen Is A Post Edit Screen
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_is_edit_page() {

	global $pagenow;

	return in_array( $pagenow, array( 'post.php', 'post-new.php' ), true );
}

/**
 * Default Settings
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_default_settings() {

	//Arguments for the collections listing page
	$collection_page = array(
		'post_type'			=> 'page',
		'post_status'		=> 'publish',
		'post_title'		=> woo_cll_get_label_plural(),
		'post_content'		=> '[woo_cll_collections][/woo_cll_collections]',
		'menu_order'		=> 0,
		'comment_status'	=> 'closed'
	);

	//Create the collections listing page
	$collection_page_id = wp_insert_post( $collection_page );

	update_option( 'woo_cll_coll_lists_page', $collection_page_id );

	//Get all settings options array
	$options = array(
		'woo_cll_delete_options'						=> '',
		'woo_cll_add_to_collection_btn_text'			=> esc_html__( 'Add to Collections', 'doket-collections-wishlist-for-woocommerce' ),
		'woo_cll_add_to_collection_btn_type'			=> 'default',
		'woo_cll_add_to_collection_link_icon'		=> 'fa fa-star',
		'woo_cll_pagination_options'					=> 10,
		'woo_cll_no_of_col_items_list'				=> WOO_CLL_NUM_COL_COLL_LIST,
		'woo_cll_scroll_options'						=> '',
		'woo_cll_collection_subtitle_text'			=> '',
		'woo_cll_enable_follow_coll_author'			=> '',
		'woo_cll_enable_editor_coll_desc'			=> '',
		'woo_cll_enable_woo_myaccount_page'			=> 'yes',
		/* translators: 1: Collection label, plural (lowercase), 2: Collection label, plural (lowercase) */
		'woo_cll_display_product_collections_text'	=> sprintf( esc_html__( 'you already have added this in below %1$s: {%2$s}', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural( true ), woo_cll_get_label_plural( true ) ),
		'woo_cll_enable_sorting_on_collections'		=> 'yes',
		'woo_cll_enable_sorting_on_collection_items'	=> 'yes',
		'woo_cll_sharing_facebook'					=> '',
		'woo_cll_sharing_twitter'					=> '',
		'woo_cll_sharing_whatsapp'					=> '',
		'woo_cll_sharing_pinterest'					=> '',
		'woo_cll_sharing_copy_link'					=> '',
		'woo_cll_sharing_email'						=> 'yes'
	);

	//Loop for update all settings options
	foreach( $options as $key => $value ) {
		update_option( $key, $value );
	}
}

/**
 * Plugin Action Links
 *
 * Adds a Settings link to the plugin list.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_add_plugin_links( $links ) {

	$plugin_links = array(
		'<a href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=woo-cll-settings' ) ) . '">' . esc_html__( 'Settings', 'doket-collections-wishlist-for-woocommerce' ) . '</a>',
	);

	return array_merge( $plugin_links, $links );
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'woo_cll_add_plugin_links' );

/**
 * WooCommerce Missing Notice
 *
 * Admin notice shown when WooCommerce is not active.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_woocommerce_missing_notice() {

	if( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	?>
	<div class="notice notice-error">
		<p><?php esc_html_e( 'Doket - Collections Wishlist for WooCommerce requires WooCommerce to be installed and active.', 'doket-collections-wishlist-for-woocommerce' ); ?></p>
	</div>
	<?php
}

//add action to declare WooCommerce feature compatibility
add_action( 'before_woocommerce_init', 'woo_cll_declare_wc_compatibility' );

/**
 * HPOS Compatibility
 *
 * Declares compatibility with WooCommerce High-Performance Order Storage.
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_declare_wc_compatibility() {

	if( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {

		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}

//add action to load plugin
add_action( 'plugins_loaded', 'woo_cll_plugin_loaded' );

/**
 * Load Plugin
 *
 * Handles to load plugin after
 * dependent plugin is loaded
 * successfully
 *
 * @package Doket - Collections Wishlist for WooCommerce
 * @since 1.0.0
 */
function woo_cll_plugin_loaded() {

	//WooCommerce is required
	if( ! class_exists( 'WooCommerce' ) ) {

		add_action( 'admin_notices', 'woo_cll_woocommerce_missing_notice' );
		return;
	}

	global $woo_cll_model, $woo_cll_admin, $woo_cll_scripts, $woo_cll_shortcode,
			$woo_cll_public, $woo_cll_metabox, $woo_cll_admin_meta;

	//Model class handles most of the data layer
	require_once( WOO_CLL_DIR . '/includes/class-woo-cll-model.php' );
	$woo_cll_model = new Woo_Cll_Model();

	//Scripts and styles
	require_once( WOO_CLL_DIR . '/includes/class-woo-cll-scripts.php' );
	$woo_cll_scripts = new Woo_Cll_Scripts();
	$woo_cll_scripts->add_hooks();

	//Front end
	require_once( WOO_CLL_DIR . '/includes/class-woo-cll-public.php' );
	$woo_cll_public = new Woo_Cll_Public();
	$woo_cll_public->add_hooks();

	//Admin markup helpers for the collections panel
	require_once( WOO_CLL_ADMIN . '/class-woo-cll-admin-meta.php' );
	$woo_cll_admin_meta = new Woo_Cll_Admin_Meta();

	//Admin pages and menus
	require_once( WOO_CLL_ADMIN . '/class-woo-cll-admin.php' );
	$woo_cll_admin = new Woo_Cll_Admin();
	$woo_cll_admin->add_hooks();

	//Shortcodes
	require_once( WOO_CLL_DIR . '/includes/class-woo-cll-shortcodes.php' );
	$woo_cll_shortcode = new Woo_Cll_Shortcodes();
	$woo_cll_shortcode->add_hooks();

	if( woo_cll_is_edit_page() ) { //Only on the post add and edit screens

		require_once( WOO_CLL_META_DIR . '/class-woo-cll-meta-box.php' );
		$woo_cll_metabox = new Woo_Cll_Meta_Box();
		$woo_cll_metabox->add_hooks();
	}

	//Template layer
	require_once( WOO_CLL_DIR . '/includes/woo-cll-template-functions.php' );
	require_once( WOO_CLL_DIR . '/includes/woo-cll-template-hooks.php' );

	//Add to collection block
	require_once( WOO_CLL_BLOCK_DIR . 'collections/index.php' );
}

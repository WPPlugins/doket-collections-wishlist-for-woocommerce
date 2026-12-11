<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Social Share Functions
 *
 * Handles the registry of the social networks which are available for sharing a
 * collection, along with the helpers used to build the share links and icons.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */

/**
 * Get Social Networks
 *
 * Handles to get all the share destinations supported by the plugin.
 *
 * Every network holds:
 * 	label	- Label shown on the button and on the settings page
 * 	option	- Option name which enables / disables the network
 * 	type	- link ( share url ), email ( email popup ) or copy ( copy to clipboard )
 * 	url		- Share url, supports the {url}, {title} and {image} placeholders
 * 	url_desktop - Optional share url used when the visitor is not on a phone
 * 	popup	- Whether the share url should be opened in a small popup window
 * 	tip		- Optional note shown next to the checkbox on the settings page
 * 	color	- Brand color used for the button
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_get_social_networks() {

	$networks = array(
		'facebook'	=> array(
			'label'	=> esc_html__( 'Facebook', 'doket-collections-wishlist-for-woocommerce' ),
			'option'=> 'woo_cll_sharing_facebook',
			'type'	=> 'link',
			'url'	=> 'https://www.facebook.com/sharer/sharer.php?u={url}',
			'popup'	=> true,
			'color'	=> '#1877f2',
		),
		'twitter'	=> array(
			'label'	=> esc_html__( 'X (Twitter)', 'doket-collections-wishlist-for-woocommerce' ),
			'option'=> 'woo_cll_sharing_twitter',
			'type'	=> 'link',
			'url'	=> 'https://twitter.com/intent/tweet?url={url}&text={title}',
			'popup'	=> true,
			'color'	=> '#000000',
		),
		'whatsapp'	=> array(
			'label'			=> esc_html__( 'WhatsApp', 'doket-collections-wishlist-for-woocommerce' ),
			'option'		=> 'woo_cll_sharing_whatsapp',
			'type'			=> 'link',
			'url'			=> 'https://api.whatsapp.com/send?text={title}%20{url}', // hands the message to the app
			'url_desktop'	=> 'https://web.whatsapp.com/send?text={title}%20{url}', // WhatsApp Web
			'popup'			=> false,
			'color'			=> '#25d366',
		),
		'pinterest'	=> array(
			'label'	=> esc_html__( 'Pinterest', 'doket-collections-wishlist-for-woocommerce' ),
			'option'=> 'woo_cll_sharing_pinterest',
			'type'	=> 'link',
			'url'	=> 'https://www.pinterest.com/pin/create/button/?url={url}&description={title}&media={image}',
			'popup'	=> true,
			'color'	=> '#e60023',
		),
		'email'		=> array(
			'label'	=> esc_html__( 'Share Via Email', 'doket-collections-wishlist-for-woocommerce' ),
			'option'=> 'woo_cll_sharing_email',
			'type'	=> 'email',
			'color'	=> '#5f6b7a',
		),
		'copy'		=> array(
			'label'	=> esc_html__( 'Copy Link', 'doket-collections-wishlist-for-woocommerce' ),
			'option'=> 'woo_cll_sharing_copy_link',
			'type'	=> 'copy',
			'color'	=> '#5f6b7a',
		),
	);

	return apply_filters( 'woo_cll_social_networks', $networks );
}

/**
 * Get Available Social Networks
 *
 * Handles to get the ids of the share destinations which can be turned on,
 * which is every destination of the registry above.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_get_available_social_networks() {

	$available = array_keys( woo_cll_get_social_networks() );

	return apply_filters( 'woo_cll_available_social_networks', $available );
}

/**
 * Check A Social Network Is Available
 *
 * Handles to check whether a share destination can be turned on.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_is_social_network_available( $network_id ) {

	return in_array( $network_id, woo_cll_get_available_social_networks(), true );
}

/**
 * Get Enabled Social Networks
 *
 * Handles to get only the networks which the shop owner has turned on.
 *
 * Only the destinations of the registry are returned, so an option which is
 * still set to yes for a destination this plugin does not have, left behind by
 * another release, cannot put a button on the front end.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_get_enabled_social_networks() {

	$enabled = array();

	foreach( woo_cll_get_social_networks() as $network_id => $network ) {

		if( ! woo_cll_is_social_network_available( $network_id ) ) {
			continue;
		}

		if( isset( $network['option'] ) && get_option( $network['option'] ) == 'yes' ) {
			$enabled[ $network_id ] = $network;
		}
	}

	return apply_filters( 'woo_cll_enabled_social_networks', $enabled );
}

/**
 * Get Social Share Link
 *
 * Handles to build the share url of a network for the given collection.
 * Returns an empty string for the networks which do not use a share url.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_get_social_share_link( $network_id, $coll_id, $url_key = 'url' ) {

	$networks = woo_cll_get_social_networks();

	if( ! isset( $networks[ $network_id ][ $url_key ] ) ) {
		return '';
	}

	$share_image = get_the_post_thumbnail_url( $coll_id, 'full' );

	$replacements = array(
		'{url}'		=> rawurlencode( woo_cll_get_collection_share_url( $coll_id ) ),
		'{title}'	=> rawurlencode( get_the_title( $coll_id ) ),
		'{image}'	=> rawurlencode( $share_image ? $share_image : '' ),
	);

	$share_link = str_replace( array_keys( $replacements ), array_values( $replacements ), $networks[ $network_id ][ $url_key ] );

	return apply_filters( 'woo_cll_social_share_link', $share_link, $network_id, $coll_id, $url_key );
}

/**
 * Escape Share Url
 *
 * Handles to escape a share url of a network. The allowed protocols are
 * filterable, for a destination added through the woo_cll_social_networks
 * filter which is reached through the url scheme of an app.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_esc_share_url( $share_link ) {

	return esc_url( $share_link, apply_filters( 'woo_cll_share_url_protocols', wp_allowed_protocols() ) );
}

/**
 * Get Social Icon
 *
 * Handles to get the inline SVG icon of a network. The icons are inlined so
 * that they do not depend on an icon font or on an external request.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
function woo_cll_get_social_icon( $network_id ) {

	// brand icons, drawn as a filled shape
	$brand_paths = array(
		'facebook'	=> 'M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z',
		'twitter'	=> 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
		'whatsapp'	=> 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z',
		'pinterest'	=> 'M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z',
	);

	// generic icons, drawn as an outline
	$outline_paths = array(
		'email'		=> '<rect x="2" y="4.5" width="20" height="15" rx="2"></rect><path d="m3 7 8.4 5.6a1 1 0 0 0 1.2 0L21 7"></path>',
		'copy'		=> '<path d="M10.2 13.8a4.5 4.5 0 0 0 6.7.5l2.7-2.7a4.5 4.5 0 0 0-6.4-6.4l-1.5 1.6"></path><path d="M13.8 10.2a4.5 4.5 0 0 0-6.7-.5l-2.7 2.7a4.5 4.5 0 0 0 6.4 6.4l1.5-1.6"></path>',
	);

	/**
	 * The width and the height are set on the tag as well, so the icon keeps
	 * its size on the themes which stretch the inline svg ( and before the
	 * stylesheet of the plugin is applied ).
	 */
	if( isset( $brand_paths[ $network_id ] ) ) {

		$icon = '<svg class="woocl-share-icon" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="' . $brand_paths[ $network_id ] . '"></path></svg>';

	} elseif( isset( $outline_paths[ $network_id ] ) ) {

		$icon = '<svg class="woocl-share-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $outline_paths[ $network_id ] . '</svg>';

	} else {

		$icon = '';
	}

	return apply_filters( 'woo_cll_social_icon', $icon, $network_id );
}

/**
 * Allowed HTML for the social share SVG icons, used with wp_kses()
 * when the icons are printed
 *
 * Attribute names are lowercase, wp_kses() compares them in lowercase
 * and browsers restore the SVG case ( viewBox ) when they parse the page.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.7.2
 */
function woo_cll_social_icon_allowed_html() {

	$shape_attrs = array(
		'd'               => true,
		'x'               => true,
		'y'               => true,
		'width'           => true,
		'height'          => true,
		'rx'              => true,
		'ry'              => true,
		'cx'              => true,
		'cy'              => true,
		'r'               => true,
		'x1'              => true,
		'y1'              => true,
		'x2'              => true,
		'y2'              => true,
		'points'          => true,
		'fill'            => true,
		'fill-rule'       => true,
		'clip-rule'       => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'transform'       => true,
		'class'           => true,
	);

	return array(
		'svg'      => array(
			'class'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'focusable'       => true,
			'role'            => true,
			'xmlns'           => true,
		),
		'g'        => $shape_attrs,
		'path'     => $shape_attrs,
		'rect'     => $shape_attrs,
		'circle'   => $shape_attrs,
		'ellipse'  => $shape_attrs,
		'line'     => $shape_attrs,
		'polyline' => $shape_attrs,
		'polygon'  => $shape_attrs,
		'title'    => array(),
	);
}

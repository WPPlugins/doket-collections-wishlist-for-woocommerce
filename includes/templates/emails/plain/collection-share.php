<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Collection Share Notification
 * 
 * Type : Plain
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
 
 

echo esc_html__( "Hi!", 'doket-collections-wishlist-for-woocommerce' ) . "\n\n";

/* translators: 1: Sender name, 2: Collection label, singular, 3: Site name */
echo esc_html( sprintf( __( "%1\$s has suggested you look at this %2\$s from %3\$s:", 'doket-collections-wishlist-for-woocommerce' ), $sender_name, woo_cll_get_label_singular(), $site_name ) );

//plain text email: escaped without the 'display' context, so "&" in the link is not changed to "&#038;"
echo "\n" . esc_url( $sharelink, null, 'db' ) . "\n\n";

echo esc_html( $message ) . "\n\n";

/* translators: 1: Sender name, 2: Sender email address */
echo esc_html( sprintf( __( "Reply to %1\$s by emailing %2\$s", 'doket-collections-wishlist-for-woocommerce' ), $sender_name, $sender_email ) ) . "\n\n";

echo wp_kses_post( apply_filters( 'woocommerce_email_footer_text', get_option( 'woocommerce_email_footer_text' ) ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core email filter.
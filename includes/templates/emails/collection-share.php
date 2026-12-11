<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Collection Share Notification
 * 
 * Type : HTML
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
?>

<?php do_action( 'woocommerce_email_header', $email_heading ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core email hook. ?>

<p><?php esc_html_e( 'Hi!', 'doket-collections-wishlist-for-woocommerce' ); ?></p>

<p><?php 
	/* translators: 1: Sender name, 2: Collection label, singular, 3: Site name */
	echo esc_html( sprintf( __( '%1$s has suggested you look at this %2$s from %3$s:', 'doket-collections-wishlist-for-woocommerce' ), $sender_name, woo_cll_get_label_singular(), $site_name ) );
	echo '<br />';
	echo '<a href="' . esc_url($sharelink) . '">' . esc_html( $sharelink ) . '</a>';
?></p>

<p><?php echo esc_html( $message ); ?></p>

<p><?php /* translators: 1: Sender name, 2: HTML link markup */ echo wp_kses_post( sprintf( __( 'Reply to %1$s by emailing %2$s', 'doket-collections-wishlist-for-woocommerce' ), esc_html( $sender_name ), '<a href="' . esc_url( 'mailto:' . $sender_email ) . '">' . esc_html( $sender_email ) . '</a>' ) ); ?></p>

<?php do_action( 'woocommerce_email_footer' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core email hook.
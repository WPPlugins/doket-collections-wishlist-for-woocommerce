<?php
/**
 * Social Share Button Template
 *
 * Renders a single share destination. Used for every network which shares
 * through a plain share url ( Facebook, X, WhatsApp, Pinterest ).
 *
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/social-buttons/share-button.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

//protocols allowed in the share links ( app links like whatsapp: ), used with esc_url() below
$woo_cll_share_protocols = apply_filters( 'woo_cll_share_url_protocols', wp_allowed_protocols() );
?>

<div class="woocl-share-button woocl-share-<?php echo esc_attr( $network_id );?>">
	<a href="<?php echo esc_url( $share_link, $woo_cll_share_protocols ); ?>"
		class="woocl-share-link"
		target="_blank" rel="noopener noreferrer nofollow"
		<?php if( ! empty( $desktop_link ) ) {// the script picks the one which fits the browser ?>
			data-woocl-mobile-url="<?php echo esc_url( $mobile_link, $woo_cll_share_protocols ); ?>"
			data-woocl-desktop-url="<?php echo esc_url( $desktop_link, $woo_cll_share_protocols ); ?>"
		<?php }?>
		data-woocl-popup="<?php echo ! empty( $popup ) ? '1' : '0';?>"
		style="--woocl-share-color:<?php echo esc_attr( $color );?>"
		title="<?php /* translators: %s: Network name */ echo esc_attr( sprintf( __( 'Share on %s', 'doket-collections-wishlist-for-woocommerce' ), $label ) );?>">
		<?php echo wp_kses( woo_cll_get_social_icon( $network_id ), woo_cll_social_icon_allowed_html() ); ?>
		<span class="woocl-btn-label"><?php echo esc_html( $label );?></span>
	</a>
</div>

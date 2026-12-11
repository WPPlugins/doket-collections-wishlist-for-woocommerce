<?php
/**
 * Copy Link Button Template
 *
 * Copies the collection share url to the clipboard.
 *
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/social-buttons/copy-link.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
?>

<div class="woocl-share-button woocl-share-copy">
	<a href="<?php echo esc_url( $share_url );?>"
		class="woocl-share-link woocl-copy-link"
		data-woocl-url="<?php echo esc_url( $share_url );?>"
		style="--woocl-share-color:<?php echo esc_attr( $color );?>"
		title="<?php esc_attr_e( 'Copy Link', 'doket-collections-wishlist-for-woocommerce' );?>">
		<?php echo wp_kses( woo_cll_get_social_icon( 'copy' ), woo_cll_social_icon_allowed_html() ); ?>
		<span class="woocl-btn-label"><?php echo esc_html( $label );?></span>
	</a>
</div>

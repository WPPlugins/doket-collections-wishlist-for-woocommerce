<?php
/**
 * Share via Email Button Template
 *
 * Override this template by copying it to
 * yourtheme/woocommerce/woocommerce-collections/social-buttons/email.php
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template file, loaded inside a function by wc_get_template(), so its variables are local, not global.

$color = isset( $color ) ? $color : '#5f6b7a';
?>

<div class="woocl-email woocl-share-button woocl-share-email">
	<div class="woocl-email-button">
		<a href="javascript:void(0);" class="woocl-share-link woocl-email-btn" style="--woocl-share-color:<?php echo esc_attr( $color );?>" title="<?php esc_attr_e( 'Share via Email', 'doket-collections-wishlist-for-woocommerce' );?>">
			<?php echo wp_kses( woo_cll_get_social_icon( 'email' ), woo_cll_social_icon_allowed_html() ); ?>
			<span class="woocl-btn-label"><?php esc_html_e( 'Share via Email', 'doket-collections-wishlist-for-woocommerce' );?></span>
		</a>
	</div>
</div>

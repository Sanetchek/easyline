<?php
/**
 * Header cart icon and mini-cart.
 *
 * @package easyline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cart_count = 0;
if ( function_exists( 'easyline_has_woocommerce_session' ) && easyline_has_woocommerce_session() && function_exists( 'WC' ) && WC()->cart ) {
	$cart_count = (int) WC()->cart->get_cart_contents_count();
}

$cart_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
/* translators: %d: number of items in the cart */
$cart_label = sprintf( __( 'Cart, %d items', 'easyline' ), $cart_count );
?>
<div class="cart">
  <a
    href="<?php echo esc_url( $cart_url ); ?>"
    class="cart-icon"
    aria-label="<?php echo esc_attr( $cart_label ); ?>"
  >
    <img src="<?php echo esc_url( get_template_directory_uri() . '/img/cart.png' ); ?>" alt="" />
    <span class="cart-count" id="header-cart-count" aria-live="polite" aria-atomic="true">
      <?php echo esc_html( (string) $cart_count ); ?>
    </span>
  </a>

  <div class="cart-header" id="header-mini-cart" tabindex="-1">
    <div id="updated_header_mini_cart">
      <?php
      if ( function_exists( 'easyline_has_woocommerce_session' ) && easyline_has_woocommerce_session() && function_exists( 'woocommerce_mini_cart' ) ) {
        woocommerce_mini_cart();
      }
      ?>
    </div>
  </div>
</div>

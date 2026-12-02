<?php
/**
 * Smoke tests for theme security remediation.
 */

declare(strict_types=1);

$themeRoot = dirname(__DIR__, 2);
$failed    = 0;

function security_assert(bool $condition, string $message): void {
	global $failed;
	if ($condition) {
		echo "OK: {$message}\n";
		return;
	}
	fwrite(STDERR, "FAIL: {$message}\n");
	$failed++;
}

$functions = (string) file_get_contents($themeRoot . '/functions.php');
security_assert(strpos($functions, 'AIzaSy') === false, 'functions.php must not hardcode Google Maps API key');
security_assert(strpos($functions, 'function easyline_get_google_maps_api_key') !== false, 'Maps key helper must exist');
security_assert(strpos($functions, "get_option('easyline_google_maps_api_key'") !== false, 'Maps key must be readable from option');
security_assert(strpos($functions, 'easyline_get_google_maps_api_key()') !== false, 'Maps enqueue must use helper');
security_assert(strpos($functions, 'EASYLINE_GOOGLE_MAPS_API_KEY') !== false, 'Maps helper must fall back to EASYLINE_GOOGLE_MAPS_API_KEY');
security_assert(strpos($functions, "current_user_can('manage_options')") !== false, 'WhatsApp settings save must check manage_options');
security_assert(strpos($functions, "preg_replace(\n\t\t\t'/\\D+/',") !== false || strpos($functions, "preg_replace('/\\D+/',") !== false || strpos($functions, "preg_replace(\n            '/\\D+/',") !== false, 'WhatsApp number must be digits-only on save');
security_assert(strpos($functions, "name=\"easyline_google_maps_api_key\"") !== false, 'Theme settings must expose Maps API key field');

$incFiles = array(
	'blog-categories.php',
	'custom-code.php',
	'emails.php',
	'embed-code.php',
	'medical-post.php',
	'woo.php',
);
foreach ($incFiles as $incFile) {
	$src = (string) file_get_contents($themeRoot . '/inc/' . $incFile);
	security_assert(
		strpos($src, "defined('ABSPATH')") !== false || strpos($src, 'defined( \'ABSPATH\' )') !== false,
		"inc/{$incFile} must guard ABSPATH"
	);
}

$medical = (string) file_get_contents($themeRoot . '/inc/medical-post.php');
security_assert(strpos($medical, 'save_med_category_image') !== false, 'med category image save must use dedicated nonce');
security_assert(strpos($medical, "\$('<img>',") !== false || strpos($medical, "$('<img>'") !== false, 'med category preview must build img via jQuery attrs');
security_assert(strpos($medical, ".html('<img src=") === false, 'med category preview must not string-build img HTML');

$woo = (string) file_get_contents($themeRoot . '/inc/woo.php');
security_assert(strpos($woo, 'phone_user') !== false, 'zakaz must read phone_user');
security_assert(strpos($woo, 'mail_user') === false, 'zakaz must not treat mail_user as email');

$footer = (string) file_get_contents($themeRoot . '/footer.php');
security_assert(strpos($footer, 'name="phone_user"') !== false, 'footer inquiry form must use phone_user');

$commonJs = (string) file_get_contents($themeRoot . '/js/common.js');
security_assert(strpos($commonJs, 'easylineIsSafeRedirectUrl') !== false, 'common.js must validate product_url redirects');
security_assert(strpos($commonJs, 'easylineFragmentSelectors') !== false, 'common.js must allowlist fragment selectors');
security_assert(strpos($commonJs, "searchParams.set('add_to_wishlist'") !== false, 'wishlist must set add_to_wishlist via URLSearchParams');
security_assert(strpos($commonJs, 'parseInt(p_id, 10)') !== false, 'wishlist must coerce product id to integer');
security_assert(strpos($commonJs, "trigger('added_to_cart'") !== false, 'WC add-to-cart handlers must trigger added_to_cart for fragments');
security_assert(strpos($commonJs, 'phone_user') !== false, 'inquiry validation must target phone_user');
security_assert(strpos($commonJs, 'email_user') === false, 'inquiry validation must not use email_user');

$singleProduct = (string) file_get_contents($themeRoot . '/single-product.php');
security_assert(strpos($singleProduct, 'esc_html( $product_attr )') !== false, 'product attribute output must be escaped');
security_assert(strpos($singleProduct, "wp_kses_post( (string) get_field( 'text'") !== false, 'ACF product text must use wp_kses_post');

$business = (string) file_get_contents($themeRoot . '/template-business_order_page.php');
security_assert(strpos($business, 'esc_attr( trim( (string) $city[\'city_name\'] ) )') !== false, 'city option values must use esc_attr');
security_assert(strpos($business, 'wp_kses_post( (string) $item[\'short_description\'] )') !== false, 'business order descriptions must use wp_kses_post');
security_assert(strpos($business, 'wp_json_encode') !== false, 'business order alert must use wp_json_encode');
security_assert(strpos($business, 'console.log') === false, 'business order must not console.log responses');

$medCategories = (string) file_get_contents($themeRoot . '/template-med_categories.php');
security_assert(strpos($medCategories, "preg_replace( '/\\D+/', '',") !== false, 'WhatsApp href must sanitize digits');
security_assert(strpos($medCategories, 'esc_url( $whatsapp_href )') !== false, 'WhatsApp href must use esc_url');

$miniCart = (string) file_get_contents($themeRoot . '/woocommerce/cart/mini-cart.php');
security_assert(strpos($miniCart, 'esc_html( $first_name') !== false, 'mini-cart user name must be escaped');

$taxonomy = (string) file_get_contents($themeRoot . '/taxonomy-med_category.php');
security_assert(strpos($taxonomy, 'wp_kses_post( $term_description )') !== false, 'term description must use wp_kses_post');

$search = (string) file_get_contents($themeRoot . '/search.php');
security_assert(strpos($search, 'get_search_query()') !== false, 'search.php must use get_search_query()');
security_assert(strpos($search, '$_GET["s"]') === false && strpos($search, "\$_GET['s']") === false, 'search.php must not read raw $_GET[s]');

$envExample = (string) file_get_contents($themeRoot . '/.env.example');
security_assert(strpos($envExample, 'EASYLINE_GOOGLE_MAPS_API_KEY') !== false, '.env.example must document Maps key constant');

exit($failed > 0 ? 1 : 0);

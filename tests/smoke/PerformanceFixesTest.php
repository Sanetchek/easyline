<?php
/**
 * Smoke tests for theme performance / crash-prevention fixes.
 */

declare(strict_types=1);

$themeRoot = dirname(__DIR__, 2);
$failed    = 0;

function perf_assert(bool $condition, string $message): void {
	global $failed;
	if ($condition) {
		echo "OK: {$message}\n";
		return;
	}
	fwrite(STDERR, "FAIL: {$message}\n");
	$failed++;
}

$productCat = (string) file_get_contents($themeRoot . '/taxonomy-product_cat.php');
perf_assert(strpos($productCat, "'posts_per_page'         => -1") === false, 'product_cat must not use posts_per_page => -1');
perf_assert(strpos($productCat, 'posts_per_page') !== false && strpos($productCat, '24') !== false, 'product_cat must paginate (~24)');
perf_assert(strpos($productCat, 'wc_get_product') !== false, 'product_cat must use wc_get_product');
perf_assert(strpos($productCat, 'paginate_links') !== false, 'product_cat must expose pagination');

$blog = (string) file_get_contents($themeRoot . '/template-blog.php');
perf_assert(strpos($blog, 'query_posts') === false, 'template-blog must not use query_posts');
perf_assert(strpos($blog, "'posts_per_page' => 12") !== false, 'template-blog must paginate (12 per page)');
perf_assert(strpos($blog, "'posts_per_page' => -1") === false, 'template-blog must not use posts_per_page => -1');
perf_assert(strpos($blog, 'the_content') === false, 'template-blog must not render full the_content in list');

$category = (string) file_get_contents($themeRoot . '/category.php');
perf_assert(strpos($category, "'posts_per_page' => -1") === false, 'category.php must not use posts_per_page => -1');

$recipes = (string) file_get_contents($themeRoot . '/template-blog_recipies_page.php');
perf_assert(strpos($recipes, "'posts_per_page' => -1") === false, 'recipes template must not use posts_per_page => -1');

$cart = (string) file_get_contents($themeRoot . '/template-parts/header/cart.php');
perf_assert(strpos($cart, 'easyline_has_woocommerce_session') !== false, 'header cart must be session-aware');

$woo = (string) file_get_contents($themeRoot . '/inc/woo.php');
perf_assert(strpos($woo, 'function easyline_has_woocommerce_session') !== false, 'woo.php must define session helper');
perf_assert(strpos($woo, 'add_foobar') === false, 'dead add_foobar endpoint must be removed');
perf_assert(strpos($woo, "check_ajax_referer('easyline_ajax'") !== false, 'AJAX handlers must verify nonce');
perf_assert(strpos($woo, 'easyline_ajax_rate_limit') !== false, 'zakaz must rate-limit');
perf_assert(strpos($woo, 'HTTP_HOST') === false, 'zakaz must not build From from HTTP_HOST');
perf_assert(strpos($woo, 'contact@easyline.co.il') !== false, 'zakaz must use fixed From domain');
perf_assert(strpos($woo, "/^[a-f0-9]{32}$/") !== false, 'set_quantity_custom must validate cart item key format');

$emails = (string) file_get_contents($themeRoot . '/inc/emails.php');
perf_assert(strpos($emails, "check_ajax_referer('easyline_ajax'") !== false, 'business_order must verify nonce');

$commonJs = (string) file_get_contents($themeRoot . '/js/common.js');
perf_assert(strpos($commonJs, '.load(location.href') === false, 'common.js must not full-page .load(location.href)');
perf_assert(strpos($commonJs, 'easylineApplyFragments') !== false, 'common.js must apply AJAX fragments');
perf_assert(strpos($commonJs, "typeof $.fn.apImageZoom") !== false, 'common.js must guard apImageZoom when zoom script is conditional');

$functions = (string) file_get_contents($themeRoot . '/functions.php');
perf_assert(strpos($functions, 'needs_zoom') !== false || strpos($functions, 'is_singular(\'product\')') !== false, 'zoom assets must be conditional');
perf_assert(strpos($functions, 'easylineAjax') !== false, 'functions.php must localize easylineAjax nonce');

$mhp = (string) file_get_contents($themeRoot . '/inc/muscle-health-performance.php');
if (preg_match('/function easyline_mhp_default_product_ids\(\)\s*\{([\s\S]*?)\n\}/', $mhp, $mhpFn)) {
	perf_assert(strpos($mhpFn[1], 'posts_per_page') === false, 'MHP default product IDs must not use posts_per_page scan');
	perf_assert(strpos($mhpFn[1], '$wpdb->prepare') !== false, 'MHP default product IDs must use targeted SQL lookup');
} else {
	perf_assert(false, 'MHP default product IDs function must exist');
}

$business = (string) file_get_contents($themeRoot . '/template-business_order_page.php');
perf_assert(strpos($business, 'easyline_israel_cities') !== false, 'business order cities query must be transient-cached');

$images = (string) file_get_contents($themeRoot . '/inc/images.php');
perf_assert(is_file($themeRoot . '/inc/images.php'), 'inc/images.php must exist');
perf_assert(strpos($images, 'function easyline_attachment_id') !== false, 'images helper must define easyline_attachment_id');
perf_assert(strpos($images, 'function easyline_image') !== false, 'images helper must define easyline_image');
perf_assert(strpos($images, 'function easyline_image_src') !== false, 'images helper must define easyline_image_src');
perf_assert(strpos($images, "function_exists( 'liteimage' )") !== false || strpos($images, 'function_exists(\'liteimage\')') !== false, 'easyline_image must guard liteimage()');
perf_assert(strpos($images, 'wp_get_attachment_image') !== false, 'easyline_image must fall back to wp_get_attachment_image');

$functionsFull = (string) file_get_contents($themeRoot . '/functions.php');
perf_assert(strpos($functionsFull, "inc/images.php") !== false, 'functions.php must require images helper');
perf_assert(strpos($functionsFull, 'easyline_needs_slick') !== false, 'slick CSS must be conditional');
perf_assert(strpos($functionsFull, 'easyline_preload_critical_fonts') !== false, 'critical fonts must be preloaded');
perf_assert(strpos($functionsFull, 'easyline_asset_version') !== false, 'assets must use filemtime versions');

$index = (string) file_get_contents($themeRoot . '/template-index.php');
perf_assert(strpos($index, 'background-image:url(') === false, 'home slider must not use inline background-image');
perf_assert(strpos($index, 'easyline_image') !== false, 'home slider must use easyline_image');
perf_assert(
	strpos($index, "fetchpriority") !== false && strpos($index, "'high'") !== false,
	'first home slide must set fetchpriority high'
);

$sidebar = (string) file_get_contents($themeRoot . '/sidebar.php');
perf_assert(strpos($sidebar, "['banner']['url']") === false && strpos($sidebar, '["banner"]["url"]') === false, 'sidebar banners must not use full banner URL');
perf_assert(strpos($sidebar, 'easyline_image') !== false, 'sidebar banners must use easyline_image');

$logo = (string) file_get_contents($themeRoot . '/template-parts/header/logo.php');
perf_assert(strpos($logo, 'easyline_image') !== false, 'logo must use easyline_image');
perf_assert(strpos($logo, "['url']") === false, 'logo must not echo raw ACF url');

$styleCss = (string) file_get_contents($themeRoot . '/css/style.css');
perf_assert(strpos($styleCss, 'font-display: swap') !== false, 'fonts must set font-display swap');
perf_assert(strpos($styleCss, '/wp-content/themes/easyline/img/') === false, 'style.css must not reference old easyline theme image paths');
perf_assert(strpos($styleCss, 'MyriadHebrew') === false, 'unused Myriad @font-face must be removed');

exit($failed > 0 ? 1 : 0);

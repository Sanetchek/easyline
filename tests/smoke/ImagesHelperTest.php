<?php
/**
 * Smoke tests for LiteImage / WP image helpers.
 */

declare(strict_types=1);

$themeRoot = dirname(__DIR__, 2);
$failed    = 0;

function images_assert(bool $condition, string $message): void
{
	global $failed;
	if ($condition) {
		echo "OK: {$message}\n";
		return;
	}
	fwrite(STDERR, "FAIL: {$message}\n");
	$failed++;
}

$imagesPath = $themeRoot . '/inc/images.php';
images_assert(is_file($imagesPath), 'inc/images.php exists');

$images = (string) file_get_contents($imagesPath);
images_assert(strpos($images, 'declare(strict_types=1)') !== false, 'images helper uses strict types');
images_assert(strpos($images, 'function easyline_attachment_id') !== false, 'easyline_attachment_id defined');
images_assert(strpos($images, 'function easyline_image(') !== false, 'easyline_image defined');
images_assert(strpos($images, 'function easyline_image_src') !== false, 'easyline_image_src defined');
images_assert(strpos($images, 'function easyline_acf_image') !== false, 'easyline_acf_image defined');
images_assert(
	strpos($images, "function_exists( 'liteimage' )") !== false
	|| strpos($images, "function_exists('liteimage')") !== false,
	'liteimage() is guarded with function_exists'
);
images_assert(strpos($images, 'wp_get_attachment_image') !== false, 'WP attachment image fallback present');
images_assert(strpos($images, 'wp_get_attachment_image_src') !== false, 'WP attachment src fallback present');
images_assert(strpos($images, 'easyline_wp_size_from_thumb') !== false, 'thumb-to-WP-size mapper present');

$templates = array(
	'template-index.php' => 'home',
	'sidebar.php' => 'sidebar',
	'footer.php' => 'footer',
	'template-parts/header/logo.php' => 'logo',
	'template-about.php' => 'about',
	'template-contact.php' => 'contact',
	'template-faq.php' => 'faq',
	'template-products.php' => 'products',
	'single-product.php' => 'single-product',
	'template-parts/pages/muscle-health-performance/section-hero.php' => 'mhp-hero',
);

foreach ($templates as $relative => $label) {
	$path = $themeRoot . '/' . $relative;
	$content = is_file($path) ? (string) file_get_contents($path) : '';
	images_assert($content !== '', "{$label} template readable");
	images_assert(strpos($content, 'easyline_image') !== false, "{$label} uses easyline_image");
}

$index = (string) file_get_contents($themeRoot . '/template-index.php');
images_assert(strpos($index, 'background-image:url(') === false, 'home slider has no CSS background-image markup');

exit($failed > 0 ? 1 : 0);

<?php
/**
 * Smoke test: theme-wide accessibility foundations.
 */

declare(strict_types=1);

$themeRoot = dirname(__DIR__, 2);
$failed    = 0;

$assertContains = static function (string $haystack, string $needle, string $message) use (&$failed): void {
	if (strpos($haystack, $needle) === false) {
		fwrite(STDERR, 'FAIL: ' . $message . PHP_EOL);
		$failed++;
		return;
	}
	echo 'PASS: ' . $message . PHP_EOL;
};

$assertNotContains = static function (string $haystack, string $needle, string $message) use (&$failed): void {
	if (strpos($haystack, $needle) !== false) {
		fwrite(STDERR, 'FAIL: ' . $message . PHP_EOL);
		$failed++;
		return;
	}
	echo 'PASS: ' . $message . PHP_EOL;
};

$header = (string) file_get_contents($themeRoot . '/header.php');
$assertContains($header, 'skip-link', 'header.php must include a skip link.');
$assertContains($header, 'href="#main"', 'Skip link must target #main.');
$assertContains($header, 'skip-link-nav', 'Skip link must sit inside a landmark nav.');

$styleCss = (string) file_get_contents($themeRoot . '/css/style.css');
$assertContains($styleCss, '.screen-reader-text', 'Global CSS must define .screen-reader-text.');
$assertContains($styleCss, 'prefers-reduced-motion', 'Global CSS must respect reduced motion.');
$assertContains($styleCss, ':focus-visible', 'Global CSS must define :focus-visible styles.');

$customCode = (string) file_get_contents($themeRoot . '/inc/custom-code.php');
$assertContains($customCode, 'aria-expanded', 'Mobile menu toggle must expose aria-expanded.');
$assertContains($customCode, 'aria-controls="primary-menu"', 'Mobile menu toggle must control primary-menu.');
$assertContains($customCode, '<button', 'Mobile menu toggle must be a button.');

$mainMenu = (string) file_get_contents($themeRoot . '/template-parts/header/main-menu.php');
$assertContains($mainMenu, "esc_attr__( 'Main Menu', 'easyline' )", 'Main menu aria-label must use esc_attr__.');
$assertNotContains($mainMenu, "<?= _e(", 'Main menu must not use _e() inside attributes.');
$assertNotContains($mainMenu, "aria-label=\"<?= _e", 'Main menu aria-label must not echo via _e().');

$footer = (string) file_get_contents($themeRoot . '/footer.php');
$assertContains($footer, 'screen-reader-text', 'Footer inquiry form must include screen-reader labels.');
$assertContains($footer, 'for="name_user"', 'Footer form must label the name field.');
$assertContains($footer, 'role="dialog"', 'Thanks popup must use dialog role.');

$faq = (string) file_get_contents($themeRoot . '/template-faq.php');
$assertContains($faq, 'aria-expanded="false"', 'Legacy FAQ must expose aria-expanded.');
$assertContains($faq, 'aria-controls', 'Legacy FAQ must expose aria-controls.');
$assertContains($faq, '<button', 'Legacy FAQ triggers must be buttons.');

$commonJs = (string) file_get_contents($themeRoot . '/js/common.js');
$assertNotContains($commonJs, "attr('alt', 'image')", 'common.js must not force generic image alt text.');
$assertNotContains($commonJs, "role': 'option'", 'common.js must not force Slick slides to role=option.');
$assertContains($commonJs, 'prefersReducedMotion', 'common.js must respect prefers-reduced-motion.');

$index = (string) file_get_contents($themeRoot . '/template-index.php');
$assertContains($index, 'id="main"', 'Index template must expose main landmark id.');
$assertContains($index, '<h1', 'Index template must include an h1.');

$quantity = (string) file_get_contents($themeRoot . '/woocommerce/global/quantity-input.php');
$assertContains($quantity, '<button type="button"', 'Quantity steppers must be buttons.');
$assertNotContains($quantity, 'javascript:void(0)', 'Quantity steppers must not use javascript:void links.');

$mains = glob($themeRoot . '/*.php') ?: [];
foreach ($mains as $mainFile) {
	$contents = (string) file_get_contents($mainFile);
	if (preg_match('/<main\b/', $contents) === 1 && strpos($contents, 'id="main"') === false) {
		fwrite(STDERR, 'FAIL: ' . basename($mainFile) . ' has <main> without id="main".' . PHP_EOL);
		$failed++;
	}
}

exit($failed > 0 ? 1 : 0);

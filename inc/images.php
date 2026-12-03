<?php
/**
 * Theme image helpers: LiteImage when available, WordPress core fallback.
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Whether LiteImage output is allowed for this request.
 *
 * Default false: production nginx returns 403 for *-liteimage-*.webp while
 * original uploads remain readable. Re-enable with:
 * add_filter( 'easyline_use_liteimage', '__return_true' );
 */
function easyline_liteimage_enabled(): bool
{
	return (bool) apply_filters('easyline_use_liteimage', false);
}

/**
 * Drop LiteImage derivatives from responsive srcset (they remain in attachment
 * metadata even when liteimage() is not used for the primary src).
 *
 * @param array<int,array{url:string,descriptor:string,value:int}>|false $sources
 * @return array<int,array{url:string,descriptor:string,value:int}>|false
 */
function easyline_filter_liteimage_srcset($sources)
{
	if (!is_array($sources) || easyline_liteimage_enabled()) {
		return $sources;
	}

	foreach ($sources as $width => $source) {
		$url = isset($source['url']) ? (string) $source['url'] : '';
		if ($url !== '' && strpos($url, '-liteimage-') !== false) {
			unset($sources[$width]);
		}
	}

	return $sources;
}
add_filter('wp_calculate_image_srcset', 'easyline_filter_liteimage_srcset', 100);

/**
 * Resolve ACF image field / attachment value to an attachment ID.
 *
 * @param mixed $field Image array, attachment ID, or URL string.
 */
function easyline_attachment_id($field): int
{
	if (is_array($field)) {
		if (!empty($field['ID'])) {
			return (int) $field['ID'];
		}
		if (!empty($field['id'])) {
			return (int) $field['id'];
		}
		if (!empty($field['url']) && is_string($field['url'])) {
			return easyline_attachment_id_from_url($field['url']);
		}

		return 0;
	}

	if (is_numeric($field)) {
		return (int) $field;
	}

	if (is_string($field) && $field !== '') {
		if (ctype_digit($field)) {
			return (int) $field;
		}
		if (filter_var($field, FILTER_VALIDATE_URL)) {
			return easyline_attachment_id_from_url($field);
		}
	}

	return 0;
}

/**
 * Resolve an attachment ID from a media URL when possible.
 */
function easyline_attachment_id_from_url(string $url): int
{
	$attachment_id = attachment_url_to_postid($url);
	if ($attachment_id > 0) {
		return (int) $attachment_id;
	}

	// Retry without size suffix: image-1024x564.jpg → image.jpg
	$stripped = preg_replace('/-\d+x\d+(?=\.[a-zA-Z0-9]+$)/', '', $url);
	if (is_string($stripped) && $stripped !== $url) {
		$attachment_id = attachment_url_to_postid($stripped);
		if ($attachment_id > 0) {
			return (int) $attachment_id;
		}
	}

	return 0;
}

/**
 * Map a LiteImage-style [width, height] thumb to a registered WP size name.
 *
 * @param array{0?:int|string,1?:int|string}|string $thumb
 */
function easyline_wp_size_from_thumb($thumb): string
{
	if ($thumb === 'full' || $thumb === [0, 0] || $thumb === ['0', '0']) {
		return 'full';
	}

	if (!is_array($thumb)) {
		return is_string($thumb) && $thumb !== '' ? $thumb : 'large';
	}

	$width  = isset($thumb[0]) ? (int) $thumb[0] : 0;
	$height = isset($thumb[1]) ? (int) $thumb[1] : 0;

	if ($width <= 0 && $height <= 0) {
		return 'full';
	}

	$max = max($width, $height);

	if ($max <= 150) {
		return 'thumbnail';
	}
	if ($max <= 400) {
		return 'medium';
	}
	if ($max <= 800) {
		return 'medium_large';
	}

	return 'large';
}

/**
 * Render a responsive image via LiteImage, or WordPress core when inactive.
 *
 * @param int                   $id        Attachment ID.
 * @param array{0:int,1:int}|string $thumb Size: [w,h] (0 = proportional) or 'full'.
 * @param array<string,mixed>   $attr      img attributes (alt, class, loading, …).
 * @param int|null              $mobile_id Optional mobile attachment for LiteImage.
 * @param array<string,mixed>   $options   Extra LiteImage keys: min, max.
 */
function easyline_image(
	int $id,
	$thumb = [1280, 0],
	array $attr = [],
	?int $mobile_id = null,
	array $options = []
): string {
	if ($id <= 0) {
		return '';
	}

	$attr = array_merge(
		[
			'decoding' => 'async',
		],
		$attr
	);

	if (function_exists('liteimage') && easyline_liteimage_enabled()) {
		$data = array_merge(
			[
				'thumb' => $thumb,
				'args'  => $attr,
			],
			$options
		);

		return (string) liteimage($id, $data, $mobile_id);
	}

	$wp_size = easyline_wp_size_from_thumb($thumb);
	$html    = wp_get_attachment_image($id, $wp_size, false, $attr);

	return is_string($html) ? $html : '';
}

/**
 * Get a sized image URL (and dimensions) via LiteImage generation or WP core.
 *
 * @param int                        $id    Attachment ID.
 * @param array{0:int,1:int}|string  $thumb Size: [w,h] or 'full'.
 * @return array{0:string,1:int,2:int}|null [url, width, height] or null.
 */
function easyline_image_src(int $id, $thumb = [1280, 0]): ?array
{
	if ($id <= 0) {
		return null;
	}

	if (
		easyline_liteimage_enabled()
		&& function_exists('liteimage_downsize')
		&& class_exists('\LiteImage\Image\ThumbnailGenerator')
	) {
		$file = get_attached_file($id);
		if (is_string($file) && $file !== '' && file_exists($file)) {
			[$width, $height] = liteimage_downsize($id, $thumb);
			$size_info        = \LiteImage\Image\ThumbnailGenerator::get_thumb_size($thumb, $id);
			$size_name        = $size_info['size_name'] ?? ('liteimage-' . (int) $width . 'x' . (int) $height);

			\LiteImage\Image\ThumbnailGenerator::generate_thumbnails(
				$id,
				$file,
				['theme' => is_array($thumb) ? $thumb : [0, 0]]
			);

			$src = wp_get_attachment_image_src($id, $size_name);
			if (is_array($src) && !empty($src[0])) {
				return [
					(string) $src[0],
					isset($src[1]) ? (int) $src[1] : (int) $width,
					isset($src[2]) ? (int) $src[2] : (int) $height,
				];
			}
		}
	}

	$wp_size = easyline_wp_size_from_thumb($thumb);
	$src     = wp_get_attachment_image_src($id, $wp_size);
	if (!is_array($src) || empty($src[0])) {
		$src = wp_get_attachment_image_src($id, 'full');
	}

	if (!is_array($src) || empty($src[0])) {
		return null;
	}

	return [
		(string) $src[0],
		isset($src[1]) ? (int) $src[1] : 0,
		isset($src[2]) ? (int) $src[2] : 0,
	];
}

/**
 * Convenience: render from an ACF image field value.
 *
 * @param mixed                      $field    ACF image value.
 * @param array{0:int,1:int}|string  $thumb    Size.
 * @param array<string,mixed>        $attr     img attributes.
 * @param mixed                      $mobile   Optional mobile ACF image value.
 * @param array<string,mixed>        $options  Extra LiteImage options.
 */
function easyline_acf_image(
	$field,
	$thumb = [1280, 0],
	array $attr = [],
	$mobile = null,
	array $options = []
): string {
	$id        = easyline_attachment_id($field);
	$mobile_id = $mobile !== null ? easyline_attachment_id($mobile) : 0;

	return easyline_image(
		$id,
		$thumb,
		$attr,
		$mobile_id > 0 ? $mobile_id : null,
		$options
	);
}

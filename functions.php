<?php
// Handle WhatsApp number option
if (!get_option('whatsapp_number')) {
    add_option('whatsapp_number', '972500000000'); // Default Israeli number
}

/**
 * Google Maps JS API key: theme option first, then wp-config constant fallback.
 */
function easyline_get_google_maps_api_key(): string {
	$from_option = sanitize_text_field((string) get_option('easyline_google_maps_api_key', ''));
	if ($from_option !== '') {
		return $from_option;
	}

	if (defined('EASYLINE_GOOGLE_MAPS_API_KEY')) {
		return sanitize_text_field((string) EASYLINE_GOOGLE_MAPS_API_KEY);
	}

	return '';
}

// Theme settings (WhatsApp + Google Maps) under Settings
add_action('admin_menu', function () {
	add_options_page(
		__('EasyLine Theme Settings', 'easyline'),
		__('EasyLine Settings', 'easyline'),
		'manage_options',
		'whatsapp-settings',
		'whatsapp_settings_page'
	);
});

function whatsapp_settings_page() {
	if (isset($_POST['save_whatsapp_settings'])) {
		if (!isset($_POST['whatsapp_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['whatsapp_nonce'])), 'save_whatsapp_settings')) {
			wp_die('Security check failed');
		}

		if (!current_user_can('manage_options')) {
			wp_die('Security check failed');
		}

		$whatsapp_number = preg_replace(
			'/\D+/',
			'',
			sanitize_text_field(wp_unslash($_POST['whatsapp_number'] ?? ''))
		);
		update_option('whatsapp_number', is_string($whatsapp_number) ? $whatsapp_number : '');

		$maps_key = sanitize_text_field(wp_unslash($_POST['easyline_google_maps_api_key'] ?? ''));
		update_option('easyline_google_maps_api_key', $maps_key);

		echo '<div class="notice notice-success"><p>' . esc_html__('Settings saved successfully.', 'easyline') . '</p></div>';
	}

	$current_number = get_option('whatsapp_number', '972500000000');
	$current_maps_key = (string) get_option('easyline_google_maps_api_key', '');
	?>
	<div class="wrap">
		<h1><?php echo esc_html__('EasyLine Theme Settings', 'easyline'); ?></h1>
		<form method="post" action="">
			<?php wp_nonce_field('save_whatsapp_settings', 'whatsapp_nonce'); ?>
			<table class="form-table">
				<tr>
					<th scope="row">
						<label for="whatsapp_number"><?php esc_html_e('WhatsApp Number', 'easyline'); ?></label>
					</th>
					<td>
						<input type="text"
							   id="whatsapp_number"
							   name="whatsapp_number"
							   value="<?php echo esc_attr((string) $current_number); ?>"
							   class="regular-text"
							   placeholder="972500000000" />
						<p class="description">
							<?php esc_html_e('Enter WhatsApp number without + sign (e.g., 972500000000 for Israel number +972-50-0000000)', 'easyline'); ?>
						</p>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="easyline_google_maps_api_key"><?php esc_html_e('Google Maps API Key', 'easyline'); ?></label>
					</th>
					<td>
						<input type="text"
							   id="easyline_google_maps_api_key"
							   name="easyline_google_maps_api_key"
							   value="<?php echo esc_attr($current_maps_key); ?>"
							   class="regular-text"
							   autocomplete="off"
							   placeholder="AIza..." />
						<p class="description">
							<?php esc_html_e('Used on the contact page map. Saved in WordPress options. If empty, falls back to EASYLINE_GOOGLE_MAPS_API_KEY in wp-config.php when defined. Restrict the key by HTTP referrer in Google Cloud Console.', 'easyline'); ?>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button(__('Save Settings', 'easyline'), 'primary', 'save_whatsapp_settings'); ?>
		</form>
	</div>
	<?php
}

// Theme Setup
function theme_setup() {
	load_theme_textdomain('easyline', get_template_directory() . '/lang');

	add_theme_support('post-thumbnails');
	add_theme_support('menus');
	add_theme_support('woocommerce');
	add_theme_support('title-tag');

	register_nav_menus(array(
		'primary'   => __('Primary Menu', 'easyline'),
		'primary2'  => __('Primary2 Menu', 'easyline'),
		'primary3'  => __('Primary3 Menu', 'easyline'),
		'primary4'  => __('Primary4 Menu', 'easyline'),
		'header'    => __('Header Menu', 'easyline'),
	));

	if (function_exists('add_image_size')) {
		add_image_size('custom', 100, 100);
	}
}
add_action('after_setup_theme', 'theme_setup');

// Init-related: Register taxonomy, enable excerpts, disable unwanted features
function theme_init_cleanup() {
	// Add excerpt support to pages
	add_post_type_support('page', 'excerpt');

	// Disable XML-RPC
	add_filter('xmlrpc_enabled', '__return_false');

	// Remove unused head elements
	remove_action('wp_head', 'wp_shortlink_wp_head', 10);
	remove_action('template_redirect', 'wp_shortlink_header', 11);
	remove_action('wp_head', 'rel_canonical');
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_filter('the_excerpt', 'wpautop');
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

	// Register Custom Taxonomy
	register_taxonomy('taxonomy2', array('sale'), array(
		'labels' => array(
			'name' => 'Genres',
			'singular_name' => 'Genre',
			'search_items' => 'Search Genres',
			'all_items' => 'All Genres',
			'edit_item' => 'Edit Genre',
			'update_item' => 'Update Genre',
			'add_new_item' => 'Add New Genre',
			'new_item_name' => 'New Genre Name',
			'menu_name' => 'Genre',
		),
		'public' => true,
		'hierarchical' => true,
		'show_ui' => true,
		'show_admin_column' => true,
		'rewrite' => true,
	));
}
add_action('init', 'theme_init_cleanup');

// Scripts & Styles
/**
 * Theme asset version based on filemtime.
 */
function easyline_asset_version(string $relative_path): ?string {
	$path = get_template_directory() . $relative_path;
	return file_exists($path) ? (string) filemtime($path) : null;
}

/**
 * Whether current view needs Slick carousel CSS.
 */
function easyline_needs_slick(): bool {
	if (is_front_page() || is_home()) {
		return true;
	}

	if (
		is_singular('product')
		|| is_post_type_archive('product')
		|| is_tax('product_cat')
		|| is_page_template('template-index.php')
		|| is_page_template('template-cat.php')
		|| is_page_template('template-products.php')
	) {
		return true;
	}

	if (function_exists('get_field')) {
		$banners = get_field('banners', 'options');
		if (is_array($banners) && $banners !== []) {
			return true;
		}
	}

	return false;
}

function theme_enqueue_assets() {
	$uri = get_template_directory_uri();

	// Styles
	wp_enqueue_style('bootstrap', $uri . '/css/bootstrap.min.css', array(), easyline_asset_version('/css/bootstrap.min.css'));
	wp_enqueue_style('magnific', $uri . '/css/magnific-popup.css', array(), easyline_asset_version('/css/magnific-popup.css'));

	if (easyline_needs_slick()) {
		wp_enqueue_style('slick', $uri . '/css/slick.css', array(), easyline_asset_version('/css/slick.css'));
		wp_enqueue_style('slick-theme', $uri . '/css/slick-theme.css', array('slick'), easyline_asset_version('/css/slick-theme.css'));
	}

	wp_enqueue_style('style', $uri . '/css/style.css', array(), easyline_asset_version('/css/style.css'));
	wp_enqueue_style('awesome', $uri . '/css/font-awesome.min.css', array(), easyline_asset_version('/css/font-awesome.min.css'));

	// Scripts
	wp_enqueue_script('app', $uri . '/js/app.js', array('jquery'), easyline_asset_version('/js/app.js'), true);
	wp_enqueue_script('magnific', $uri . '/js/jquery.magnific-popup.min.js', array('jquery'), easyline_asset_version('/js/jquery.magnific-popup.min.js'), true);

	$needs_zoom = is_singular('product') || is_page_template('template-products.php');
	if ($needs_zoom) {
		wp_enqueue_script('hammer', $uri . '/js/hammer.min.js', array('jquery'), easyline_asset_version('/js/hammer.min.js'), true);
		wp_enqueue_script('mousewheel', $uri . '/js/jquery.mousewheel.min.js', array('jquery'), easyline_asset_version('/js/jquery.mousewheel.min.js'), true);
		wp_enqueue_script('zoom2', $uri . '/js/ap-image-zoom.js', array('jquery'), easyline_asset_version('/js/ap-image-zoom.js'), true);
	}

	wp_enqueue_script('commonjs', $uri . '/js/common.js', array('jquery', 'app'), easyline_asset_version('/js/common.js'), true);

	// Google Maps (contact template): option first, then wp-config constant.
	if (is_page_template('template-contact.php')) {
		$maps_key = easyline_get_google_maps_api_key();
		if ($maps_key !== '') {
			// add_query_arg() encodes the value; do not pre-encode.
			$maps_url = add_query_arg(
				'key',
				$maps_key,
				'https://maps.googleapis.com/maps/api/js'
			);
			wp_enqueue_script('google-maps', esc_url_raw($maps_url), array(), null, true);
		}
	}

	if (is_page_template('template-muscle-health-performance.php')) {
		wp_enqueue_style(
			'muscle-health-performance',
			$uri . '/css/pages/muscle-health-performance.css',
			array('style'),
			easyline_asset_version('/css/pages/muscle-health-performance.css')
		);
	}

	// Dequeue WP block styles
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-rtl-css');

	$ajax_data = array(
		'url'   => admin_url('admin-ajax.php'),
		'nonce' => wp_create_nonce('easyline_ajax'),
	);
	wp_localize_script('app', 'admin_ajax', $ajax_data);
	wp_localize_script('commonjs', 'easylineAjax', $ajax_data);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_assets');

/**
 * Preload critical Open Sans Hebrew faces.
 */
function easyline_preload_critical_fonts(): void {
	$uri = get_template_directory_uri();
	$regular = $uri . '/fonts/opensanshebrew/OpenSansHebrew-Regular.woff';
	$bold    = $uri . '/fonts/opensanshebrew/OpenSansHebrew-Bold.woff';

	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff" crossorigin>' . "\n",
		esc_url($regular)
	);
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff" crossorigin>' . "\n",
		esc_url($bold)
	);
}
add_action('wp_head', 'easyline_preload_critical_fonts', 1);

// Remove wp-embed script from footer
function theme_remove_wp_embed() {
	wp_deregister_script('wp-embed');
}
add_action('wp_footer', 'theme_remove_wp_embed');

// ACF Options Page
if (function_exists('acf_add_options_page')) {
	acf_add_options_page(array(
		'page_title' => 'Theme Options',
		'menu_title' => 'Theme Options',
		'position' => 2,
		'icon_url' => get_template_directory_uri() . '/img/logo-short.png',
	));
}

function get_page_id_med_products() {
	$page_id = 6660;
	return $page_id;
}

/** Image helpers (LiteImage + WP fallback) */
require_once get_template_directory() . '/inc/images.php';

/** Custom Code */
require_once(get_template_directory() . '/inc/custom-code.php');

/** Emails */
require_once(get_template_directory() . '/inc/emails.php');

/** Embed Code */
require_once(get_template_directory() . '/inc/embed-code.php');

/** WooCommerce */
require_once(get_template_directory() . '/inc/woo.php');

/** Medical Post */
require_once(get_template_directory() . '/inc/medical-post.php');

/** Blog Categories */
require_once(get_template_directory() . '/inc/blog-categories.php');

/** Muscle Health & Performance */
require_once(get_template_directory() . '/inc/muscle-health-performance.php');

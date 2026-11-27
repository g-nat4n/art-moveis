<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

add_action('after_setup_theme', static function (): void {
	load_theme_textdomain('mareli', MARELI_THEME_DIR . '/languages');

	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	]);
	add_theme_support('woocommerce', [
		'thumbnail_image_width' => 600,
		'single_image_width'    => 900,
		'product_grid'          => [
			'default_rows'    => 4,
			'min_rows'        => 1,
			'default_columns' => 3,
			'min_columns'     => 2,
			'max_columns'     => 4,
		],
	]);
	add_theme_support('wc-product-gallery-zoom');
	add_theme_support('wc-product-gallery-lightbox');
	add_theme_support('wc-product-gallery-slider');

	register_nav_menus([
		'primary' => __('Menu principal', 'mareli'),
		'footer'  => __('Menu rodapé', 'mareli'),
	]);
});

/** Evita crop quadrado que estica no card 3:4. */
add_filter('woocommerce_get_image_size_thumbnail', static function (): array {
	return [
		'width'  => 600,
		'height' => 800,
		'crop'   => 0,
	];
});
add_filter('woocommerce_get_image_size_single', static function (): array {
	return [
		'width'  => 900,
		'height' => 1200,
		'crop'   => 0,
	];
});
add_filter('woocommerce_get_image_size_gallery_thumbnail', static function (): array {
	return [
		'width'  => 160,
		'height' => 200,
		'crop'   => 0,
	];
});

add_action('widgets_init', static function (): void {
	register_sidebar([
		'name'          => __('Rodapé', 'mareli'),
		'id'            => 'footer-1',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<p class="eyebrow">',
		'after_title'   => '</p>',
	]);
});

add_filter('body_class', static function (array $classes): array {
	$classes[] = 'mareli-theme';
	return $classes;
});

/** Open Graph básico (sem plugin SEO). */
add_action('wp_head', static function (): void {
	$title = wp_get_document_title();
	$desc  = get_bloginfo('description', 'display');
	$url   = is_singular() ? get_permalink() : home_url(add_query_arg([]));
	$img   = '';
	if (is_singular() && has_post_thumbnail()) {
		$img = (string) get_the_post_thumbnail_url(null, 'large');
	}
	if ($img === '' && function_exists('wc_placeholder_img_src') && is_product()) {
		global $product;
		if ($product instanceof WC_Product && $product->get_image_id()) {
			$src = wp_get_attachment_image_src($product->get_image_id(), 'large');
			$img = is_array($src) ? (string) $src[0] : '';
		}
	}
	if ($img === '') {
		$img = MARELI_THEME_URI . '/assets/img/brand/logo-navbar.png';
	}
	echo '<meta property="og:locale" content="pt_BR">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr(is_product() ? 'product' : 'website') . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr(wp_strip_all_tags((string) $desc)) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url((string) $url) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url($img) . '">' . "\n";
	echo '<meta name="description" content="' . esc_attr(wp_strip_all_tags((string) $desc)) . '">' . "\n";
}, 5);
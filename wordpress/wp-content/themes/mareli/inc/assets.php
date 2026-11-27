<?php
declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

add_action('wp_enqueue_scripts', static function (): void {
	wp_enqueue_style(
		'Mareli-main',
		MARELI_THEME_URI . '/assets/css/main.css',
		[],
		MARELI_THEME_VERSION
	);

	wp_enqueue_style(
		'Mareli-art-moveis',
		MARELI_THEME_URI . '/assets/css/art-moveis.css',
		['Mareli-main'],
		MARELI_THEME_VERSION
	);

	wp_enqueue_script(
		'Mareli-main',
		MARELI_THEME_URI . '/assets/js/main.js',
		[],
		MARELI_THEME_VERSION,
		['in_footer' => true, 'strategy' => 'defer']
	);

	wp_localize_script('Mareli-main', 'MareliTheme', [
		'ajaxUrl' => admin_url('admin-ajax.php'),
		'homeUrl' => home_url('/'),
	]);
});

/** Defer scripts do tema (cart/pdp/checkout). */
add_filter('script_loader_tag', static function (string $tag, string $handle): string {
	$defer = ['Mareli-main', 'Mareli-cart', 'Mareli-pdp', 'Mareli-checkout'];
	if (! in_array($handle, $defer, true) || str_contains($tag, ' defer')) {
		return $tag;
	}
	return str_replace(' src', ' defer src', $tag);
}, 10, 2);

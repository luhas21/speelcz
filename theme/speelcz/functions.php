<?php
/**
 * SPEEL PRAHA theme setup.
 *
 * @package speelcz
 */

declare(strict_types=1);

function speelcz_setup(): void {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('custom-logo');

	register_nav_menus([
		'primary' => __('Hlavní navigace', 'speelcz'),
		'footer' => __('Patička', 'speelcz'),
	]);
}
add_action('after_setup_theme', 'speelcz_setup');

function speelcz_assets(): void {
	$theme_version = wp_get_theme()->get('Version');

	wp_enqueue_style('speelcz-style', get_stylesheet_uri(), [], $theme_version);
	wp_enqueue_script('speelcz-main', get_template_directory_uri() . '/assets/src/js/main.js', [], $theme_version, true);
}
add_action('wp_enqueue_scripts', 'speelcz_assets');

function speelcz_content_width(): void {
	$GLOBALS['content_width'] = 1180;
}
add_action('after_setup_theme', 'speelcz_content_width', 0);

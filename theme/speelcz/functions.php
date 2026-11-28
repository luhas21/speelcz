<?php
/**
 * SPEEL PRAHA theme setup.
 *
 * @package speelcz
 */

declare(strict_types=1);

require_once get_template_directory() . '/inc/updater.php';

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
	$theme_directory = get_template_directory();
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style('speelcz-style', get_stylesheet_uri(), [], $theme_version);

	$tailwind_css = $theme_directory . '/assets/dist/theme.css';
	if (file_exists($tailwind_css)) {
		wp_enqueue_style('speelcz-tailwind', $theme_uri . '/assets/dist/theme.css', [], (string) filemtime($tailwind_css));
	}

	$bundle = $theme_directory . '/assets/dist/index.js';
	$bundle_uri = $theme_uri . '/assets/dist/index.js';
	if (file_exists($bundle)) {
		wp_enqueue_script('speelcz-main', $bundle_uri, ['wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n'], (string) filemtime($bundle), true);
	}
}
add_action('wp_enqueue_scripts', 'speelcz_assets');

function speelcz_register_blocks(): void {
	$bundle = get_template_directory() . '/assets/dist/index.js';
	if (! file_exists($bundle)) {
		return;
	}

	$tailwind_css = get_template_directory() . '/assets/dist/theme.css';
	if (file_exists($tailwind_css)) {
		wp_register_style(
			'speelcz-tailwind',
			get_template_directory_uri() . '/assets/dist/theme.css',
			[],
			(string) filemtime($tailwind_css)
		);
	}

	wp_register_script(
		'speelcz-blocks',
		get_template_directory_uri() . '/assets/dist/index.js',
		['wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n'],
		(string) filemtime($bundle),
		true
	);

	register_block_type('speelcz/hero', [
		'editor_script' => 'speelcz-blocks',
		'style' => 'speelcz-tailwind',
	]);
}
add_action('init', 'speelcz_register_blocks');

function speelcz_content_width(): void {
	$GLOBALS['content_width'] = 1180;
}
add_action('after_setup_theme', 'speelcz_content_width', 0);

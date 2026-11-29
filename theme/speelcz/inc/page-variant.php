<?php
/**
 * Settings of a single page: light or blue colour variant and hiding the title.
 *
 * Light or blue colour variant of a single page. The colours of both variants
 * are in assets/src/css/tailwind.css, the editor control in
 * assets/src/page-variant/index.js.
 *
 * @package speelcz
 */

declare(strict_types=1);

const SPEELCZ_VARIANT_META = 'speelcz_variant';
const SPEELCZ_HIDE_TITLE_META = 'speelcz_hide_title';

function speelcz_sanitize_variant(mixed $value): string {
	return $value === 'blue' ? 'blue' : 'light';
}

function speelcz_register_variant_meta(): void {
	// The REST API exposes post meta only for types supporting custom fields.
	add_post_type_support('page', 'custom-fields');
	register_post_meta('page', SPEELCZ_VARIANT_META, [
		'type' => 'string',
		'single' => true,
		'default' => 'light',
		'show_in_rest' => true,
		'sanitize_callback' => 'speelcz_sanitize_variant',
		'auth_callback' => static fn (bool $allowed, string $key, int $post_id): bool => current_user_can('edit_post', $post_id),
	]);
	register_post_meta('page', SPEELCZ_HIDE_TITLE_META, [
		'type' => 'boolean',
		'single' => true,
		'default' => false,
		'show_in_rest' => true,
		'sanitize_callback' => 'rest_sanitize_boolean',
		'auth_callback' => static fn (bool $allowed, string $key, int $post_id): bool => current_user_can('edit_post', $post_id),
	]);
}
add_action('init', 'speelcz_register_variant_meta');

function speelcz_current_variant(): string {
	return is_page() ? speelcz_sanitize_variant(get_post_meta(get_queried_object_id(), SPEELCZ_VARIANT_META, true)) : 'light';
}

/**
 * @param string[] $classes Body classes.
 * @return string[]
 */
function speelcz_variant_body_class(array $classes): array {
	$classes[] = 'speel-variant-' . speelcz_current_variant();
	return $classes;
}
add_filter('body_class', 'speelcz_variant_body_class');

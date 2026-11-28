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

/**
 * Register the GitHub update channel for this active theme.
 *
 * WordPress does not natively check arbitrary GitHub releases. The updater is
 * kept in the theme so the site needs no companion plugin. It only runs while
 * this theme is active, which is the intended production setup.
 */
const SPEELCZ_THEME_GITHUB_REPOSITORY = 'luhas21/speelcz';
const SPEELCZ_THEME_SLUG = 'speelcz';

add_filter('update_themes_github.com', 'speelcz_theme_github_update_from_core', 10, 4);
add_filter('pre_set_site_transient_update_themes', 'speelcz_theme_github_update_transient');
add_filter('site_transient_update_themes', 'speelcz_theme_github_update_transient');
add_action('load-update-core.php', 'speelcz_theme_prepare_manual_update_check');

function speelcz_theme_prepare_manual_update_check(): void {
	if (! isset($_GET['force-check'])) {
		return;
	}

	delete_site_transient('speelcz_theme_github_release_v2_stage');
	delete_site_transient('speelcz_theme_github_release_v2_stable');
}

/**
 * Provide a custom update response through WordPress' native Update URI API.
 *
 * @param array|false $update Existing update response.
 * @param array        $theme_data Theme headers.
 * @param string       $theme_stylesheet Theme stylesheet slug.
 * @param string[]     $locales Installed locales.
 * @return array|false
 */
function speelcz_theme_github_update_from_core($update, array $theme_data, string $theme_stylesheet, array $locales) {
	if ($theme_stylesheet !== SPEELCZ_THEME_SLUG) {
		return $update;
	}

	$channel = defined('SPEELCZ_UPDATE_CHANNEL') && SPEELCZ_UPDATE_CHANNEL === 'stage' ? 'stage' : 'stable';
	$release = speelcz_theme_github_release($channel);
	if (! $release || ! isset($release['version'], $release['package'])) {
		return $update;
	}

	if (! speelcz_theme_is_newer_version($release['version'], $theme_data['Version'], $channel)) {
		return $update;
	}

	return [
		'id' => 'https://github.com/' . SPEELCZ_THEME_GITHUB_REPOSITORY,
		'theme' => SPEELCZ_THEME_SLUG,
		'version' => $release['version'],
		'url' => $release['url'],
		'package' => $release['package'],
		'requires' => '6.4',
		'requires_php' => '8.1',
	];
}

/**
 * Fallback for hosts where the normal WordPress.org update check fails.
 *
 * @param object|false $transient Theme update transient.
 * @return object|false
 */
function speelcz_theme_github_update_transient($transient) {
	if (! is_object($transient)) {
		$transient = new stdClass();
	}

	if (! isset($transient->checked[SPEELCZ_THEME_SLUG])) {
		return $transient;
	}

	$channel = defined('SPEELCZ_UPDATE_CHANNEL') && SPEELCZ_UPDATE_CHANNEL === 'stage' ? 'stage' : 'stable';
	$release = speelcz_theme_github_release($channel);
	if (! $release || ! isset($release['version'], $release['package'])) {
		return $transient;
	}

	$current_version = (string) $transient->checked[SPEELCZ_THEME_SLUG];
	if (! speelcz_theme_is_newer_version($release['version'], $current_version, $channel)) {
		return $transient;
	}

	$transient->response[SPEELCZ_THEME_SLUG] = [
		'id' => 'https://github.com/' . SPEELCZ_THEME_GITHUB_REPOSITORY,
		'theme' => SPEELCZ_THEME_SLUG,
		'new_version' => $release['version'],
		'version' => $release['version'],
		'url' => $release['url'],
		'package' => $release['package'],
		'requires' => '6.4',
		'requires_php' => '8.1',
	];

	return $transient;
}

/**
 * Fetch and cache the newest stable or stage release.
 *
 * @return array<string, string>|null
 */
function speelcz_theme_github_release(string $channel): ?array {
	$cache_key = 'speelcz_theme_github_release_v2_' . $channel;
	$manual_check = is_admin() && isset($_GET['force-check']);
	if (! $manual_check) {
		$cached = get_site_transient($cache_key);
		if (is_array($cached)) {
			return $cached;
		}
	}

	$response = wp_remote_get(
		'https://api.github.com/repos/' . SPEELCZ_THEME_GITHUB_REPOSITORY . '/releases?per_page=30',
		[
			'timeout' => 8,
			'headers' => [
				'Accept' => 'application/vnd.github+json',
				'User-Agent' => 'SPEEL-PRAHA-WordPress-Theme',
			],
		]
	);

	if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
		return null;
	}

	$releases = json_decode(wp_remote_retrieve_body($response), true);
	if (! is_array($releases)) {
		return null;
	}

	$best_release = null;
	foreach ($releases as $release) {
		if (! is_array($release) || ! empty($release['draft'])) {
			continue;
		}
		$is_stage = ! empty($release['prerelease']);
		if (($channel === 'stage') !== $is_stage || empty($release['assets'])) {
			continue;
		}

		foreach ($release['assets'] as $asset) {
			$name = is_array($asset) && isset($asset['name']) ? (string) $asset['name'] : '';
			if (preg_match('/^speelcz-theme-(.+)\.zip$/', $name, $matches) !== 1) {
				continue;
			}

			$candidate = [
				'version' => sanitize_text_field($matches[1]),
				'package' => esc_url_raw((string) $asset['browser_download_url']),
				'url' => esc_url_raw((string) $release['html_url']),
			];

			if (null === $best_release || speelcz_theme_is_newer_version($candidate['version'], $best_release['version'], $channel)) {
				$best_release = $candidate;
			}
		}
	}

	if (null !== $best_release) {
		set_site_transient($cache_key, $best_release, 5 * MINUTE_IN_SECONDS);
	}

	return $best_release;
}

function speelcz_theme_is_newer_version(string $new_version, string $current_version, string $channel): bool {
	if ($channel !== 'stage' || preg_match('/^(.+)-stage\.(\d+)$/', $new_version, $new_match) !== 1) {
		return version_compare($new_version, $current_version, '>');
	}

	if (preg_match('/^(.+)-stage\.(\d+)$/', $current_version, $current_match) === 1) {
		if (version_compare($new_match[1], $current_match[1], '>')) {
			return true;
		}
		return $new_match[1] === $current_match[1] && (int) $new_match[2] > (int) $current_match[2];
	}

	return version_compare($new_match[1], $current_version, '>=');
}

function speelcz_content_width(): void {
	$GLOBALS['content_width'] = 1180;
}
add_action('after_setup_theme', 'speelcz_content_width', 0);

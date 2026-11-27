<?php
/**
 * Plugin Name: SPEEL PRAHA GitHub Updater
 * Description: Nabízí aktualizace šablony SPEEL PRAHA z GitHub releases.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * Author: SPEEL PRAHA s.r.o.
 * License: GPL-2.0-or-later
 *
 * @package speelcz-github-updater
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

const SPEELCZ_GITHUB_REPOSITORY = 'luhas21/speelcz';
const SPEELCZ_GITHUB_THEME_SLUG = 'speelcz';

add_filter('pre_set_site_transient_update_themes', 'speelcz_github_update_theme');

/**
 * Add the newest matching GitHub release to WordPress theme updates.
 *
 * @param object|false $transient Theme update transient.
 * @return object|false
 */
function speelcz_github_update_theme($transient) {
	if (! is_object($transient) || ! isset($transient->checked[SPEELCZ_GITHUB_THEME_SLUG])) {
		return $transient;
	}

	$release = speelcz_github_get_release();
	if (! $release || ! isset($release['version'], $release['package'])) {
		return $transient;
	}

	$current_theme = wp_get_theme(SPEELCZ_GITHUB_THEME_SLUG);
	$channel = defined('SPEELCZ_UPDATE_CHANNEL') && SPEELCZ_UPDATE_CHANNEL === 'stage' ? 'stage' : 'stable';
	if (! speelcz_github_is_newer_version($release['version'], $current_theme->get('Version'), $channel)) {
		return $transient;
	}

	$transient->response[SPEELCZ_GITHUB_THEME_SLUG] = [
		'theme' => SPEELCZ_GITHUB_THEME_SLUG,
		'new_version' => $release['version'],
		'url' => $release['url'],
		'package' => $release['package'],
		'requires' => '6.4',
		'requires_php' => '8.1',
	];

	return $transient;
}

/**
 * Compare stable and stage versions. Stage builds must be able to update a
 * stable base version, for example 0.1.0 -> 0.1.0-stage.4.
 */
function speelcz_github_is_newer_version(string $new_version, string $current_version, string $channel): bool {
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

/**
 * Fetch and cache the latest stable or stage release.
 *
 * @return array<string, string>|null
 */
function speelcz_github_get_release(): ?array {
	$channel = defined('SPEELCZ_UPDATE_CHANNEL') && SPEELCZ_UPDATE_CHANNEL === 'stage' ? 'stage' : 'stable';
	$cache_key = 'speelcz_github_release_' . $channel;
	$cached = get_site_transient($cache_key);
	if (is_array($cached)) {
		return $cached;
	}

	$endpoint = 'https://api.github.com/repos/' . SPEELCZ_GITHUB_REPOSITORY . '/releases';
	$response = wp_remote_get($endpoint . '?per_page=30', [
		'timeout' => 8,
		'headers' => [
			'Accept' => 'application/vnd.github+json',
			'User-Agent' => 'SPEEL-PRAHA-WordPress-Updater',
		],
	]);

	if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
		return null;
	}

	$releases = json_decode(wp_remote_retrieve_body($response), true);
	if (! is_array($releases)) {
		return null;
	}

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

			$result = [
				'version' => sanitize_text_field($matches[1]),
				'package' => esc_url_raw((string) $asset['browser_download_url']),
				'url' => esc_url_raw((string) $release['html_url']),
			];
			set_site_transient($cache_key, $result, 5 * MINUTE_IN_SECONDS);
			return $result;
		}
	}

	return null;
}

<?php
/**
 * Theme updates from GitHub releases.
 *
 * WordPress does not natively check arbitrary GitHub releases. The updater is
 * kept in the theme so the site needs no companion plugin. It only runs while
 * this theme is active, which is the intended production setup.
 *
 * @package speelcz
 */

declare(strict_types=1);

const SPEELCZ_THEME_GITHUB_REPOSITORY = 'luhas21/speelcz';
const SPEELCZ_THEME_SLUG = 'speelcz';
const SPEELCZ_THEME_RELEASE_CACHE = 'speelcz_theme_github_release_v3_';

add_filter('update_themes_github.com', 'speelcz_theme_github_update_from_core', 10, 4);
add_filter('pre_set_site_transient_update_themes', 'speelcz_theme_github_update_transient');
add_filter('site_transient_update_themes', 'speelcz_theme_github_update_transient');
// Priority 1: the cache must be cleared before core runs its own update check on this hook.
add_action('load-update-core.php', 'speelcz_theme_prepare_manual_update_check', 1);

function speelcz_theme_update_channel(): string {
	return defined('SPEELCZ_UPDATE_CHANNEL') && SPEELCZ_UPDATE_CHANNEL === 'stage' ? 'stage' : 'stable';
}

function speelcz_theme_prepare_manual_update_check(): void {
	if (! isset($_GET['force-check'])) {
		return;
	}

	delete_site_transient(SPEELCZ_THEME_RELEASE_CACHE . 'stage');
	delete_site_transient(SPEELCZ_THEME_RELEASE_CACHE . 'stable');
}

/**
 * Return the release that should be offered for the installed version.
 *
 * @return array<string, string>|null
 */
function speelcz_theme_available_update(string $current_version): ?array {
	$channel = speelcz_theme_update_channel();
	$release = speelcz_theme_github_release($channel);

	if (! $release || ! speelcz_theme_is_newer_version($release['version'], $current_version, $channel)) {
		return null;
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
 * Provide a custom update response through WordPress' native Update URI API.
 *
 * @param array|false $update Existing update response.
 * @param array       $theme_data Theme headers.
 * @param string      $theme_stylesheet Theme stylesheet slug.
 * @param string[]    $locales Installed locales.
 * @return array|false
 */
function speelcz_theme_github_update_from_core($update, array $theme_data, string $theme_stylesheet, array $locales) {
	if ($theme_stylesheet !== SPEELCZ_THEME_SLUG) {
		return $update;
	}

	return speelcz_theme_available_update((string) $theme_data['Version']) ?? $update;
}

/**
 * Fallback for hosts where the normal WordPress.org update check fails.
 *
 * @param object|false $transient Theme update transient.
 * @return object|false
 */
function speelcz_theme_github_update_transient($transient) {
	if (! is_object($transient) || ! isset($transient->checked[SPEELCZ_THEME_SLUG])) {
		return $transient;
	}

	$update = speelcz_theme_available_update((string) $transient->checked[SPEELCZ_THEME_SLUG]);
	if ($update) {
		$transient->response[SPEELCZ_THEME_SLUG] = $update + ['new_version' => $update['version']];
	}

	return $transient;
}

/**
 * Fetch and cache the newest stable or stage release.
 *
 * Failures are cached too, so an unreachable or rate limited API does not slow
 * down every admin page.
 *
 * @return array<string, string>|null
 */
function speelcz_theme_github_release(string $channel): ?array {
	$cache_key = SPEELCZ_THEME_RELEASE_CACHE . $channel;
	$cached = get_site_transient($cache_key);
	if (is_array($cached)) {
		return $cached ?: null;
	}

	$release = speelcz_theme_fetch_github_release($channel);
	set_site_transient($cache_key, $release ?? [], 5 * MINUTE_IN_SECONDS);

	return $release;
}

/**
 * Query GitHub. Stable uses the "latest release" endpoint, which does not depend
 * on how many pre-releases exist. Stage picks the highest version among the
 * listed pre-releases; CI keeps their number low.
 *
 * @return array<string, string>|null
 */
function speelcz_theme_fetch_github_release(string $channel): ?array {
	$path = $channel === 'stage' ? '/releases?per_page=30' : '/releases/latest';
	$response = wp_remote_get(
		'https://api.github.com/repos/' . SPEELCZ_THEME_GITHUB_REPOSITORY . $path,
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
	if ($channel !== 'stage') {
		$releases = [$releases];
	}

	$best_release = null;
	foreach ($releases as $release) {
		if (! is_array($release) || ! empty($release['draft']) || empty($release['assets'])) {
			continue;
		}
		if (($channel === 'stage') !== ! empty($release['prerelease'])) {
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

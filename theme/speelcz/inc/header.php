<?php
/**
 * Header: logo for both colour variants, menu extras and language switcher.
 * Styles are in assets/src/css/header.css, behaviour in assets/src/js/header.js.
 *
 * @package speelcz
 */

declare(strict_types=1);

const SPEELCZ_SEPARATOR_META = '_speelcz_separator';

/**
 * The light variant uses the core custom logo, the blue one its own setting.
 * Both fall back to the logos shipped with the theme.
 */
function speelcz_logo(): string {
	$blue = speelcz_current_variant() === 'blue';
	$id = (int) get_theme_mod($blue ? 'speelcz_logo_blue' : 'custom_logo');
	$attributes = ['class' => 'site-brand__logo', 'alt' => get_bloginfo('name')];

	if ($id > 0) {
		$image = wp_get_attachment_image($id, 'medium', false, $attributes);
		if ($image !== '') {
			return $image;
		}
	}

	return sprintf(
		'<img class="%s" src="%s" alt="%s" width="96" height="42">',
		esc_attr($attributes['class']),
		esc_url(get_template_directory_uri() . '/assets/images/logo-' . ($blue ? 'white' : 'blue') . '.svg'),
		esc_attr($attributes['alt'])
	);
}

function speelcz_customize_logo(WP_Customize_Manager $customizer): void {
	$customizer->add_setting('speelcz_logo_blue', ['sanitize_callback' => 'absint']);
	$customizer->add_control(new WP_Customize_Media_Control($customizer, 'speelcz_logo_blue', [
		'label' => __('Logo pro modrou variantu', 'speelcz'),
		'section' => 'title_tagline',
		'mime_type' => 'image',
		'priority' => 9,
	]));
}
add_action('customize_register', 'speelcz_customize_logo');

function speelcz_separator_field(string $item_id): void {
	?>
	<p class="description description-wide">
		<label>
			<input type="checkbox" name="speelcz_separator[<?php echo esc_attr($item_id); ?>]" value="1" <?php checked(get_post_meta((int) $item_id, SPEELCZ_SEPARATOR_META, true), '1'); ?>>
			<?php esc_html_e('Oddělovač // před položkou', 'speelcz'); ?>
		</label>
	</p>
	<?php
}
add_action('wp_nav_menu_item_custom_fields', 'speelcz_separator_field');

function speelcz_save_separator(int $menu_id, int $item_id): void {
	// Saved only from the menu screen; other updates must keep the value.
	$nonce = isset($_POST['update-nav-menu-nonce']) ? sanitize_text_field(wp_unslash($_POST['update-nav-menu-nonce'])) : '';
	if (! wp_verify_nonce($nonce, 'update-nav_menu') || ! current_user_can('edit_theme_options')) {
		return;
	}
	if (isset($_POST['speelcz_separator'][$item_id])) {
		update_post_meta($item_id, SPEELCZ_SEPARATOR_META, '1');
	} else {
		delete_post_meta($item_id, SPEELCZ_SEPARATOR_META);
	}
}
add_action('wp_update_nav_menu_item', 'speelcz_save_separator', 10, 2);

/**
 * @param string[] $classes Menu item classes.
 * @return string[]
 */
function speelcz_menu_item_classes(array $classes, WP_Post $item, stdClass $args, int $depth): array {
	if (($args->theme_location ?? '') === 'primary' && $depth === 0 && get_post_meta($item->ID, SPEELCZ_SEPARATOR_META, true) === '1') {
		$classes[] = 'has-separator';
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'speelcz_menu_item_classes', 10, 4);

/**
 * A button opening the submenu, needed for touch and keyboard.
 */
function speelcz_submenu_toggle(string $output, WP_Post $item, int $depth, stdClass $args): string {
	if (($args->theme_location ?? '') !== 'primary' || ! in_array('menu-item-has-children', (array) $item->classes, true)) {
		return $output;
	}
	/* translators: %s: menu item title. */
	$label = sprintf(__('Podmenu: %s', 'speelcz'), wp_strip_all_tags($item->title));
	return $output . '<button type="button" class="site-menu__toggle" aria-expanded="false" aria-label="' . esc_attr($label) . '"></button>';
}
add_filter('walker_nav_menu_start_el', 'speelcz_submenu_toggle', 10, 4);

/**
 * Printed only while TranslatePress is active and has a second language.
 */
function speelcz_language_switcher(): void {
	if (! function_exists('trp_custom_language_switcher')) {
		return;
	}
	$languages = trp_custom_language_switcher();
	if (count($languages) < 2) {
		return;
	}
	// Each language is named in itself and must not be translated.
	$names = ['cs' => 'Česky', 'en' => 'English'];
	$current = substr(determine_locale(), 0, 2);
	?>
	<ul class="site-languages" aria-label="<?php esc_attr_e('Jazyk webu', 'speelcz'); ?>" data-no-translation>
		<?php foreach ($languages as $code => $language) : ?>
			<?php $short = substr((string) $code, 0, 2); ?>
			<li>
				<a href="<?php echo esc_url($language['current_page_url']); ?>" lang="<?php echo esc_attr($short); ?>"<?php echo $short === $current ? ' aria-current="true"' : ''; ?>><?php echo esc_html($names[$short] ?? $language['language_name']); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

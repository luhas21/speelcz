<?php
/**
 * Footer: four widget areas and two texts editable in the Customizer.
 * Styles are in assets/src/css/footer.css.
 *
 * @package speelcz
 */

declare(strict_types=1);

const SPEELCZ_FOOTER_COLUMNS = 4;
const SPEELCZ_SLOGAN = 'Tailored avionics, smart solutions for a global world.';
const SPEELCZ_COPYRIGHT = 'SPEEL PRAHA s.r.o.';

function speelcz_register_footer_areas(): void {
	for ($column = 1; $column <= SPEELCZ_FOOTER_COLUMNS; $column++) {
		register_sidebar([
			'id' => 'speelcz-footer-' . $column,
			/* translators: %d: column number. */
			'name' => sprintf(__('Patička – sloupec %d', 'speelcz'), $column),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget' => '</div>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		]);
	}
}
add_action('widgets_init', 'speelcz_register_footer_areas');

function speelcz_customize_footer(WP_Customize_Manager $customizer): void {
	$customizer->add_section('speelcz_footer', ['title' => __('Patička', 'speelcz')]);

	$fields = [
		'speelcz_slogan' => [SPEELCZ_SLOGAN, __('Slogan', 'speelcz')],
		'speelcz_copyright' => [SPEELCZ_COPYRIGHT, __('Text copyrightu za rokem', 'speelcz')],
	];
	foreach ($fields as $id => [$default, $label]) {
		$customizer->add_setting($id, ['default' => $default, 'sanitize_callback' => 'sanitize_text_field']);
		$customizer->add_control($id, ['label' => $label, 'section' => 'speelcz_footer']);
	}
}
add_action('customize_register', 'speelcz_customize_footer');

/**
 * The footer is always dark, so it shares the logo of the blue variant.
 */
function speelcz_footer_logo(): string {
	$id = (int) get_theme_mod('speelcz_logo_blue');
	$attributes = ['class' => 'site-footer__logo', 'alt' => get_bloginfo('name')];

	if ($id > 0) {
		$image = wp_get_attachment_image($id, 'medium', false, $attributes);
		if ($image !== '') {
			return $image;
		}
	}

	return sprintf(
		'<img class="%s" src="%s" alt="%s" width="190" height="83" loading="lazy">',
		esc_attr($attributes['class']),
		esc_url(get_template_directory_uri() . '/assets/images/logo-white.svg'),
		esc_attr($attributes['alt'])
	);
}

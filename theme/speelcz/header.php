<?php
/** @package speelcz */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
	<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
		<?php echo speelcz_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
	</a>
	<button type="button" class="site-header__toggle" aria-expanded="false" aria-controls="site-nav">
		<span class="site-header__toggle-icon" aria-hidden="true"></span>
		<?php esc_html_e('Menu', 'speelcz'); ?>
	</button>
	<div class="site-header__panel" id="site-nav">
		<nav class="site-header__nav" aria-label="<?php esc_attr_e('Hlavní navigace', 'speelcz'); ?>">
			<?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-menu', 'depth' => 2, 'fallback_cb' => false]); ?>
		</nav>
		<?php speelcz_language_switcher(); ?>
	</div>
</header>

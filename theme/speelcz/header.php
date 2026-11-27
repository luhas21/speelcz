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
	<div class="site-header__inner">
		<a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
			<?php echo esc_html(get_bloginfo('name')); ?>
		</a>
		<nav aria-label="<?php esc_attr_e('Hlavní navigace', 'speelcz'); ?>">
			<?php wp_nav_menu(['theme_location' => 'primary', 'fallback_cb' => false]); ?>
		</nav>
	</div>
</header>

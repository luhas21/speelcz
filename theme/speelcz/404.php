<?php
/** @package speelcz */
get_header();
?>
<main class="site-main">
	<div class="site-main__inner">
		<h1><?php esc_html_e('Stránka nebyla nalezena.', 'speelcz'); ?></h1>
		<p><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Zpět na úvodní stránku', 'speelcz'); ?></a></p>
	</div>
</main>
<?php get_footer(); ?>

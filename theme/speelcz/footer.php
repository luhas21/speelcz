<?php /** @package speelcz */ ?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<?php wp_nav_menu(['theme_location' => 'footer', 'fallback_cb' => false]); ?>
		<small>&copy; <?php echo esc_html((string) gmdate('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?></small>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

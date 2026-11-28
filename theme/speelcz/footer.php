<?php
/** @package speelcz */

$speelcz_slogan = (string) get_theme_mod('speelcz_slogan', SPEELCZ_SLOGAN);
?>
<footer class="site-footer">
	<div class="site-footer__inner">
		<div class="site-footer__claim">
			<?php echo speelcz_footer_logo(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			<?php if ($speelcz_slogan !== '') : ?>
				<p><?php echo esc_html($speelcz_slogan); ?></p>
			<?php endif; ?>
		</div>
		<div class="site-footer__columns">
			<?php for ($speelcz_column = 1; $speelcz_column <= SPEELCZ_FOOTER_COLUMNS; $speelcz_column++) : ?>
				<?php if (is_active_sidebar('speelcz-footer-' . $speelcz_column)) : ?>
					<div class="site-footer__column">
						<?php dynamic_sidebar('speelcz-footer-' . $speelcz_column); ?>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
		<div class="site-footer__bottom">
			<span>&copy; <?php echo esc_html(wp_date('Y') . ' ' . get_theme_mod('speelcz_copyright', SPEELCZ_COPYRIGHT)); ?></span>
			<span><?php echo esc_html(get_bloginfo('name')); ?></span>
			<a href="#top"><?php esc_html_e('Zpět nahoru', 'speelcz'); ?> <span aria-hidden="true">↑</span></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>

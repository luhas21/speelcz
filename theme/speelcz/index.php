<?php
/** @package speelcz */
get_header();
?>
<main class="site-main">
	<div class="site-main__inner">
		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1><?php esc_html_e('Obsah nebyl nalezen.', 'speelcz'); ?></h1>
		<?php endif; ?>
	</div>
</main>
<?php get_footer(); ?>

<?php
/** @package speelcz */
get_header();
while (have_posts()) :
	the_post();
	?>
	<main class="site-main">
		<div class="site-main__inner">
			<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
		</div>
	</main>
	<?php
endwhile;
get_footer();

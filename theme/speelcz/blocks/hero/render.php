<?php
/**
 * Front-end markup of the speelcz/hero block. Keep the classes in step with the
 * editor component in assets/src/blocks/hero/index.js.
 *
 * @package speelcz
 *
 * @var array<string, string> $attributes Block attributes with defaults applied.
 */

declare(strict_types=1);

$alignments = [
	'left' => 'mr-auto',
	'center' => 'mx-auto',
	'right' => 'ml-auto',
];
$align = isset($alignments[$attributes['textAlign']]) ? $attributes['textAlign'] : 'left';

$elements = [
	['p', 'eyebrow', 'eyebrowColor', 'speelcz-hero__eyebrow mt-0 mb-4 w-fit text-sm font-semibold uppercase tracking-widest'],
	['h1', 'heading', 'headingColor', 'mt-0 mb-6 w-full max-w-4xl text-4xl font-bold tracking-tight md:text-6xl'],
	['p', 'text', 'textColor', 'speelcz-hero__text my-0 w-full max-w-2xl text-lg md:text-xl'],
];

$wrapper = get_block_wrapper_attributes([
	'class' => 'text-' . $align . ' px-8 py-12 md:px-12 md:py-20',
	'style' => safecss_filter_attr('background-color:' . $attributes['backgroundColor']),
]);
?>
<section <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<?php foreach ($elements as [$tag, $content, $color, $classes]) : ?>
		<?php if ($attributes[$content] !== '') : ?>
			<<?php echo $tag; ?> class="<?php echo esc_attr($classes . ' ' . $alignments[$align]); ?>" style="<?php echo esc_attr(safecss_filter_attr('color:' . $attributes[$color])); ?>"><?php echo wp_kses_post($attributes[$content]); ?></<?php echo $tag; ?>>
		<?php endif; ?>
	<?php endforeach; ?>
</section>

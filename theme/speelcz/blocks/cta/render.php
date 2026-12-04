<?php
/**
 * Front-end markup of the speelcz/cta block. Keep it in step with
 * assets/src/blocks/cta/index.js.
 *
 * @package speelcz
 *
 * @var array<string, mixed> $attributes Block attributes with defaults applied.
 */

declare(strict_types=1);

$title = trim(wp_kses((string) $attributes['title'], []));
$text = trim((string) $attributes['text']);
$label = trim(wp_kses((string) $attributes['buttonLabel'], []));
$url = esc_url((string) $attributes['buttonUrl']);
$has_button = $label !== '' && $url !== '';

if ($title === '' && $text === '' && !$has_button) {
	return;
}

$tag = 'h' . min(4, max(2, (int) $attributes['level']));
$new_tab = (bool) $attributes['newTab'];
$wrapper = get_block_wrapper_attributes();
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<?php if ($title !== '' || $text !== '') : ?>
		<div class="speel-cta__box">
			<?php if ($title !== '') : ?>
				<<?php echo $tag; ?> class="speel-cta__title"><?php echo esc_html($title); ?></<?php echo $tag; ?>>
			<?php endif; ?>
			<?php if ($text !== '') : ?>
				<p class="speel-cta__text"><?php echo wp_kses_post($text); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ($has_button) : ?>
		<a class="speel-cta__button" href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_url above. ?>"<?php echo $new_tab ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>>
			<span class="speel-cta__label"><?php echo esc_html($label); ?></span>
			<?php if ($attributes['arrow']) : ?>
				<span class="speel-cta__arrow" aria-hidden="true"></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>
</div>

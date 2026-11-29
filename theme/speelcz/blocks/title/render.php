<?php
/**
 * Front-end markup of the speelcz/title block. Keep it in step with
 * assets/src/blocks/title/index.js.
 *
 * @package speelcz
 *
 * @var array<string, mixed> $attributes Block attributes with defaults applied.
 */

declare(strict_types=1);

$lines = array_values(array_filter(
	array_map(static fn (mixed $line): string => trim(wp_kses((string) $line, [])), (array) $attributes['lines']),
	static fn (string $line): bool => $line !== ''
));
if ($lines === []) {
	return;
}

$tag = 'h' . min(3, max(1, (int) $attributes['level']));
$size = in_array($attributes['size'], ['display', 'small'], true) ? $attributes['size'] : 'section';
$variant = $attributes['variant'] === 'filled' ? 'filled' : 'outline';
$align = in_array($attributes['align'], ['center', 'right'], true) ? $attributes['align'] : 'left';
$offset = min(240, max(0, (int) $attributes['offset']));

$aside = trim((string) $attributes['aside']);
$below = trim((string) $attributes['below']);

// "align" is a reserved class prefix in WordPress, hence "is-placed-".
$wrapper = get_block_wrapper_attributes([
	'class' => 'speel-title--' . $size . ' speel-title--' . $variant . ' is-placed-' . $align . ($aside === '' ? '' : ' has-aside'),
	'style' => '--speel-offset:' . $offset . 'px;--speel-rows:' . count($lines),
]);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<div class="speel-title__inner">
	<<?php echo $tag; ?> class="speel-title__heading">
		<?php foreach ($lines as $index => $line) : ?>
			<span class="speel-title__line" style="--speel-line:<?php echo (int) $index; ?>"><?php echo $line; // phpcs:ignore WordPress.Security.EscapeOutput -- stripped by wp_kses. ?></span>
		<?php endforeach; ?>
	</<?php echo $tag; ?>>
		<?php if ($aside !== '') : ?>
			<p class="speel-title__aside"><?php echo wp_kses_post($aside); ?></p>
		<?php endif; ?>
		<?php if ($below !== '') : ?>
			<p class="speel-title__below"><?php echo wp_kses_post($below); ?></p>
		<?php endif; ?>
	</div>
</div>

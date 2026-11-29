<?php
/**
 * Front-end markup of the speelcz/grid-item block. Keep the classes in step with
 * assets/src/blocks/grid-item/index.js.
 *
 * @package speelcz
 *
 * @var array<string, mixed> $attributes Block attributes with defaults applied.
 * @var string               $content    Rendered inner blocks.
 */

declare(strict_types=1);

$align = in_array($attributes['verticalAlign'], ['top', 'bottom'], true) ? $attributes['verticalAlign'] : 'center';
$classes = [
	'speel-col-' . min(3, max(1, (int) $attributes['columns'])),
	'speel-row-' . min(12, max(1, (int) $attributes['rows'])),
	'speel-align-' . $align,
];
if (in_array($attributes['border'], ['on', 'off'], true)) {
	$classes[] = 'speel-border-' . $attributes['border'];
}
if ($attributes['fill']) {
	$classes[] = 'is-filled';
}
$wrapper = get_block_wrapper_attributes(['class' => implode(' ', $classes)]);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks. ?>
</div>

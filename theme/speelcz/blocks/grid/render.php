<?php
/**
 * Front-end markup of the speelcz/grid block.
 *
 * @package speelcz
 *
 * @var array<string, mixed>  $attributes Block attributes with defaults applied.
 * @var string                $content    Rendered cells.
 */

declare(strict_types=1);

$variant = $attributes['variant'] === 'gap' ? 'gap' : 'lines';
$gap = min(120, max(0, (int) $attributes['gap']));
$wrapper = get_block_wrapper_attributes([
	'class' => 'speel-grid--' . $variant,
	// The default gap (40 px) is left to the stylesheet, which widens it on large screens.
	'style' => $variant === 'gap' && $gap !== 40 ? '--speel-grid-gap:' . $gap . 'px' : '',
]);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- rendered inner blocks. ?>
</div>

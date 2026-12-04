<?php
/**
 * Front-end markup of the speelcz/timeline block. Keep it in step with
 * assets/src/blocks/timeline/index.js.
 *
 * @package speelcz
 *
 * @var array<string, mixed> $attributes Block attributes with defaults applied.
 */

declare(strict_types=1);

$items = [];
foreach ((array) $attributes['items'] as $item) {
	$item = (array) $item;
	$year = trim(wp_kses((string) ($item['year'] ?? ''), []));
	$title = trim(wp_kses((string) ($item['title'] ?? ''), []));
	$text = trim((string) ($item['text'] ?? ''));
	if ($year !== '') {
		$items[] = ['year' => $year, 'title' => $title, 'text' => $text];
	}
}
if ($items === []) {
	return;
}

// The ruler has about 90 slots of one tick between its end margins. Every milestone gets a whole
// and even number of them, so its tick always lands exactly on a small tick whatever the number of
// milestones is.
$slots = 2 * max(3, (int) round(45 / count($items)));
$wrapper = get_block_wrapper_attributes(['style' => '--speel-timeline-count:' . count($items) . ';--speel-timeline-slots:' . $slots]);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<ol class="speel-timeline__list">
		<?php foreach ($items as $index => $item) : ?>
			<?php $has_text = $item['title'] !== '' || $item['text'] !== ''; ?>
			<li class="speel-timeline__item">
				<?php if ($has_text) : ?>
					<button type="button" class="speel-timeline__year" aria-expanded="false" aria-controls="<?php echo esc_attr('speel-timeline-' . (int) $index . '-' . get_the_ID()); ?>"><?php echo esc_html($item['year']); ?></button>
				<?php else : ?>
					<span class="speel-timeline__year"><?php echo esc_html($item['year']); ?></span>
				<?php endif; ?>
				<span class="speel-timeline__tick" aria-hidden="true"></span>
				<?php if ($has_text) : ?>
					<div class="speel-timeline__desc" id="<?php echo esc_attr('speel-timeline-' . (int) $index . '-' . get_the_ID()); ?>">
						<?php if ($item['title'] !== '') : ?>
							<p class="speel-timeline__title"><?php echo esc_html($item['title']); ?></p>
						<?php endif; ?>
						<?php if ($item['text'] !== '') : ?>
							<p class="speel-timeline__text"><?php echo wp_kses_post($item['text']); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</div>

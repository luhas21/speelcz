<?php
/**
 * Front-end markup of the speelcz/card block. Keep it in step with
 * assets/src/blocks/card/index.js.
 *
 * @package speelcz
 *
 * @var array<string, mixed> $attributes Block attributes with defaults applied.
 */

declare(strict_types=1);

/**
 * Turns an e-mail address or a phone number into a link, anything else stays text.
 */
$speelcz_card_line = static function (string $line): string {
	$text = trim(wp_kses($line, []));
	if ($text === '') {
		return '';
	}
	if (is_email($text)) {
		return '<a href="' . esc_url('mailto:' . $text) . '">' . esc_html($text) . '</a>';
	}
	if (preg_match('/^\+?[\d\s().\-]{6,}$/', $text) === 1) {
		return '<a href="' . esc_url('tel:' . preg_replace('/[^\d+]/', '', $text)) . '">' . esc_html($text) . '</a>';
	}
	return esc_html($text);
};

$ratios = ['12/11' => '12 / 11', '1/1' => '1 / 1', '4/3' => '4 / 3', '3/4' => '3 / 4'];
$ratio = $ratios[$attributes['ratio']] ?? $ratios['12/11'];

$image_id = (int) $attributes['imageId'];
$image_alt = trim((string) $attributes['imageAlt']);
$image = '';
if ($image_id > 0) {
	$image = wp_get_attachment_image($image_id, 'large', false, $image_alt === '' ? [] : ['alt' => $image_alt]);
}
if ($image === '' && $attributes['imageUrl'] !== '') {
	$image = '<img src="' . esc_url((string) $attributes['imageUrl']) . '" alt="' . esc_attr($image_alt) . '" loading="lazy" decoding="async">';
}

$title = trim(wp_kses((string) $attributes['title'], []));
$subtitle = trim(wp_kses((string) $attributes['subtitle'], []));
$url = esc_url((string) $attributes['url']);
$lines = array_values(array_filter(array_map($speelcz_card_line, (array) $attributes['lines'])));

if ($image === '' && $title === '' && $subtitle === '' && $lines === []) {
	return;
}

$radius = min(64, max(0, (int) $attributes['radius']));

$wrapper = get_block_wrapper_attributes([
	'class' => $radius > 0 ? 'is-rounded' : '',
	'style' => '--speel-card-ratio:' . $ratio . ($radius > 0 ? ';--speel-card-radius:' . $radius . 'px' : ''),
]);
?>
<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>
	<?php if ($image !== '') : ?>
		<div class="speel-card__image"><?php echo $image; // phpcs:ignore WordPress.Security.EscapeOutput -- core or escaped above. ?></div>
	<?php endif; ?>
	<?php if ($title !== '' || $subtitle !== '' || $lines !== []) : ?>
		<div class="speel-card__text">
			<?php if ($title !== '') : ?>
				<p class="speel-card__title">
					<?php if ($url !== '') : ?>
						<a href="<?php echo $url; // phpcs:ignore WordPress.Security.EscapeOutput -- esc_url above. ?>"><?php echo esc_html($title); ?></a>
					<?php else : ?>
						<?php echo esc_html($title); ?>
					<?php endif; ?>
				</p>
			<?php endif; ?>
			<?php if ($subtitle !== '') : ?>
				<p class="speel-card__subtitle"><?php echo esc_html($subtitle); ?></p>
			<?php endif; ?>
			<?php foreach ($lines as $line) : ?>
				<p class="speel-card__line"><?php echo $line; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the closure. ?></p>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>

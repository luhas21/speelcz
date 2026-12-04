<?php
/**
 * Front-end markup of the speelcz/divider block. It is the "Airplane" look of the core separator
 * (assets/src/css/separator.css), so it reuses its classes. Keep it in step with
 * assets/src/blocks/divider/index.js.
 *
 * @package speelcz
 */

declare(strict_types=1);

$wrapper = get_block_wrapper_attributes(['class' => 'wp-block-separator is-style-speel-plane']);
?>
<hr <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by core. ?>>

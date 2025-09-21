<?php
/**
 * Cart item data (when outputting non-flat).
 *
 * @package talentnet
 */

if (!defined('ABSPATH')) {
	exit;
}
?>

	<dl class="variation">
	<?php foreach ($item_data as $data) { ?>
		<dt class="<?php echo sanitize_html_class('variation-' . $data['key']); ?>"><?php echo wp_kses_post($data['key']); ?>:&nbsp; </dt>
		<dd class="<?php echo sanitize_html_class('variation-' . $data['key']); ?>"><?php echo wp_kses_post(wpautop($data['display'])); ?></dd>
	<?php } ?>
	</dl>

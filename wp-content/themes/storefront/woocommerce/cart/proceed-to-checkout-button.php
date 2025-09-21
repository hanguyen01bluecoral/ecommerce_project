<?php
/**
 * Proceed to checkout button
 *
 * Contains the markup for the proceed to checkout button on the cart.
 *
 * @package talentnet
 */

if (!defined('ABSPATH')) {
	exit;
}
?>
<a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="btn btn-lg btn-red <?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>">
	<?php 
		esc_html_e('Tiến hành thanh toán', 'woocommerce');
	?>
</a>
	
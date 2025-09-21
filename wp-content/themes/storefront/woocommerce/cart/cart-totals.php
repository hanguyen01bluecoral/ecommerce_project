<?php
/**
 * Cart totals.
 *
 * @package talentnet
 */

if (!defined('ABSPATH')) {
	exit;
}
$current_language = apply_filters( 'wpml_current_language', NULL );
?>

	<div class="cart-totals <?php echo (WC()->customer->has_calculated_shipping()) ? 'calculated_shipping' : ''; ?>">
		
		<?php do_action('woocommerce_before_cart_totals'); ?>

		<h2>Cart Totals</h2>
		<table>
			<tbody>
				<tr class="cart-subtotal">
					<th>Subtotal</th>
					<td>
						<span id="subtotal">
							<?php wc_cart_totals_subtotal_html(); ?>
						</span>
					</td>
				</tr>
				<?php foreach (WC()->cart->get_coupons() as $code => $coupon) { ?>
					<tr class="cart-subtotal coupon-<?php echo esc_attr(sanitize_title($code)); ?>">
						<th><?php wc_cart_totals_coupon_label($coupon); ?></th>
						<td data-title="<?php echo esc_attr(wc_cart_totals_coupon_label($coupon, false)); ?>">
							<span id="voucher">
								<?php wc_cart_totals_coupon_html($coupon); ?>
							</span>
						</td>
					</tr>
				<?php } ?>

				<?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) { ?>

					<?php do_action('woocommerce_cart_totals_before_shipping'); ?>

					<?php wc_cart_totals_shipping_html(); ?>

					<?php do_action('woocommerce_cart_totals_after_shipping'); ?>

				<?php } else if (WC()->cart->needs_shipping() && get_option('woocommerce_enable_shipping_calc') === 'yes') { ?>

					<tr class="cart-subtotal">
						<th>Phí giao hàng</th>
						<td>
							<span id="shipping">
								<?php woocommerce_shipping_calculator(); ?>
							</span>
						</td>
					</tr>
				<?php } ?>

				<?php do_action('woocommerce_cart_totals_before_order_total'); ?>
					<tr>
						<th>Total</th>
						<td>
							<strong id="cart-total"><?php wc_cart_totals_order_total_html(); ?></strong>
						</td>
					</tr>
				<?php do_action('woocommerce_cart_totals_after_order_total'); ?>
				
			</tbody>
		</table>
		<div class="checkout">
			<?php do_action('woocommerce_proceed_to_checkout'); ?>
			<!-- <button class="btn btn-lg btn-red">Tiến hành thanh toán</button> -->
		</div>

		<?php do_action('woocommerce_after_cart_totals'); ?>
	</div>
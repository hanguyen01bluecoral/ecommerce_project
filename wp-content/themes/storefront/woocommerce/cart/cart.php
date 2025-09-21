<?php
/**
 * Cart Page.
 *
 * @package talentnet
 */

if (!defined('ABSPATH')) {
	exit;
}

do_action('woocommerce_before_cart'); ?>

<!-- ! cart start -->
<section class="cart-page">
	<div class="container">
		<div class="cart-page-wrapper">
			<form class="woocommerce-cart-form cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
				
				<?php do_action('woocommerce_before_cart_table'); ?>

				<!-- <div class="free-progress-bar">
					<p class="progress-bar-title">
						Add <strong>$161.00</strong> to cart and get free shipping!
					</p>
					<div class="progress-bar">
						<span class="progress"></span>
					</div>
				</div> -->
				<div class="shop-table-wrapper">
					<table class="shop-table">
						<thead>
							<th class="product-thumbnail">&nbsp;</th>
							<th class="product-thumbnail">&nbsp;</th>
							<th class="product-name">Product</th>
							<th class="product-price">Price</th>
							<th class="product-quantity">Quantity</th>
							<th class="product-subtotal">Subtotal</th>
						</thead>
						<tbody class="cart-wrapper" id="cart-product">
							<?php do_action('woocommerce_before_cart_contents'); ?>

							<?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
								$_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
								$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
								/**
								 * Filter the product name.
								 *
								 * @since 7.8.0
								 * @param string $product_name Name of the product in the cart.
								 */
								$product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

								if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
									$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
									$product_attributes = ($_product instanceof WC_Product_Variation) ? $_product->get_variation_attributes() : []; ?>

									<tr class="cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
										<td></td>
										<td class="cart-image">
											<?php $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key); ?>

											<?php
											if (!$product_permalink) {
												echo $thumbnail;
											} else {
												printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail);
											} ?>
											<?php echo apply_filters(
												'woocommerce_cart_item_remove_link',
												sprintf(
													'<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
													esc_url(wc_get_cart_remove_url($cart_item_key)),
													/* translators: %s is the product name */
													esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), $product_name)),
													esc_attr($product_id),
													esc_attr($_product->get_sku()),
													'<i class="bi bi-x delete-cart"></i>'
												),
												$cart_item_key
											); ?>
											<!-- <img src="./img/products/product1/1.png" alt="" class="cart-product-image">
											<i class="bi bi-x delete-cart"></i> -->
										</td>
										<td>
											<?php if (!$product_permalink) {
												/**
												 * Filter the product name.
												 *
												 * @since 7.8.0
												 * @param string $product_name Name of the product in the cart.
												 * @param array $cart_item The product in the cart.
												 * @param string $cart_item_key Key for the product in the cart.
												 */
												echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $product_name, $cart_item, $cart_item_key) . '&nbsp;');
											} else {
												/**
												 * Filter the product name.
												 *
												 * @since 7.8.0
												 * @param string $product_url URL the product in the cart.
												 */
												echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $product_name), $cart_item, $cart_item_key));
											}
											do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key); ?>

											<?php // Meta data.
											echo wc_get_formatted_cart_item_data($cart_item);

											// Backorder notification.
											if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
												echo wp_kses_post(
													apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id)
												);
											} ?>
										</td>
										<td>
											<?php echo apply_filters(
												'woocommerce_cart_item_price',
												WC()->cart->get_product_price($_product),
												$cart_item,
												$cart_item_key
											); ?>
										</td>
										<td>
											<?php if ($_product->is_sold_individually()) {
												$min_quantity = 1;
												$max_quantity = 1;
											} else {
												$min_quantity = 0;
												$max_quantity = $_product->get_max_purchase_quantity();
											}

											$product_quantity = woocommerce_quantity_input([
												'input_name'   => "cart[{$cart_item_key}][qty]",
												'input_value'  => $cart_item['quantity'],
												'max_value'    => $max_quantity,
												'min_value'    => $min_quantity,
												'product_name' => $product_name,
											], $_product, false);

											echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); ?>
										</td>
										<td>
											<?php echo apply_filters(
												'woocommerce_cart_item_subtotal',
												WC()->cart->get_product_subtotal($_product, $cart_item['quantity']),
												$cart_item,
												$cart_item_key
											); ?>
										</td>
									</tr>
								<?php }
							} ?>
							
							<?php do_action('woocommerce_cart_contents'); ?>
							
						</tbody>
					</table>
					<div class="action-wrapper">
						<div class="coupon">
							<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="Coupon code" />
							<button class="btn btn-black btn-md" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>">Apply </button>
						</div>
						<?php do_action('woocommerce_cart_coupon'); ?>

						<div class="update-cart">
							<button type="submit" class="btn btn-red btn-md btn2" name="update_cart"
								value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"
								aria-label="<?php esc_attr_e('Update cart', 'woocommerce'); ?>">
								<?php esc_html_e('Update cart', 'woocommerce'); ?>
							</button>
						</div>

						<?php do_action('woocommerce_cart_actions'); ?>

						<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
					</div>
				</div>

				<?php do_action('woocommerce_after_cart_table'); ?>
			</form>
			<div class="cart-collaterals">
				<?php
				/**
				 * Cart collaterals hook.
				 *
				 * @hooked woocommerce_cross_sell_display
				 * @hooked woocommerce_cart_totals - 10
				 */
				do_action('woocommerce_cart_collaterals'); ?>
			</div>
		</div>
	</div>
</section>
<!-- ! cart end -->

<?php do_action('woocommerce_after_cart');

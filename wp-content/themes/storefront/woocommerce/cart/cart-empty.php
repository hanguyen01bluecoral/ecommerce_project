<?php
/**
 * Empty cart page.
 *
 * @package talentnet
 */

if (!defined('ABSPATH')) {
	exit;
}

/*
 * @hooked wc_empty_cart_message - 10
 */
// do_action('woocommerce_cart_is_empty');
?>

<section class="cart-emty">
	<div class="emty-content container">
		<svg class="w-16 h-16 sm:w-24 sm:h-24 mx-auto text-gray-300" fill="none" stroke="#e5e7eb" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6H19"></path></svg>
		<h1>Your Cart is Empty</h1>
		<p>Looks like you haven't added any items to your cart yet.</p>
		<a href="/shop" class="btn1 btn-primary3">Tiếp tục mua sắm</a>
	</div>
</section>
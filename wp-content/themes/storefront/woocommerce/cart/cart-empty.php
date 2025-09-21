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
do_action('woocommerce_cart_is_empty');

if (wc_get_page_id('shop') > 0) { ?>
	<p class="return-to-shop">
		<a class="button wc-backward<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>"
			href="<?php echo esc_url(apply_filters('woocommerce_return_to_shop_redirect', wc_get_page_permalink('shop'))); ?>">
			<?php
			/**
			 * Filter "Return To Shop" text.
			 *
			 * @since 4.6.0
			 * @param string $default_text Default text.
			 */
			echo esc_html(apply_filters('woocommerce_return_to_shop_text', __('Return to Home', 'woocommerce'))); ?>
		</a>
	</p>
<?php } ?>

<?php
$events = get_posts(
	array(
		'post_type' => 'product',
		'posts_per_page' => -1,
		'orderby' => 'meta_value',
		'meta_key' => 'WooCommerceEventsDateTimestamp',
		'order' => 'DESC',
		'meta_query' => array(
			'relation' => 'AND',
			array(
				'key' => 'WooCommerceEventsDateTimestamp',
				'value' => time(),
				'compare' => '>'
			)
		)
	)
);
?>
<?php if (count($events) > 0): ?>
	<section class="panel panel-event-listing no-pd custom-margin-top-40px">
		<div class="p-head">
			<h2><?php _e('Upcoming events', 'talentnet'); ?></h2>
			<?php
				$current_site = bcr_get_current_site();
				$current_language = apply_filters( 'wpml_current_language', NULL );
				
				$events_context_path = 'events/';
				if ($current_site == 'vietnam') {
					$events_context_path = $current_language == 'vi' ? 'su-kien/' : 'events/';
				}
			?>
			<a class="link" href="<?php echo get_home_url(null, '/' . $events_context_path); ?>" title="<?php _e('Explore all events', 'talentnet'); ?>">
				<span class="txt"><?php _e('Explore all events', 'talentnet'); ?></span>
				<span class="icon-arrow-right-op2"></span>
			</a>
		</div>
		<div data-list="">
			<?php foreach ($events as $event): ?>
				<div data-item="" class="wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".1s"
					style="visibility: visible; animation-duration: 0.5s; animation-delay: 0.1s; animation-name: fadeInUp;">
					<div class="box" data-hover-scale="">
						<div class="date">
							<?php
								$product_end_timestamp = get_product_end_timestamp($event->ID);
								$product_start_timestamp = get_event_start_timestamp($event->ID);
								$product_start_timestamp = !empty( $product_start_timestamp ) ? $product_start_timestamp : get_product_start_timestamp($event->ID);
								
								if ( !empty( $product_end_timestamp ) ) {
									$end_date = date("d", $product_end_timestamp );
									$start_date = date("d", $product_start_timestamp );

									if ( $end_date == $start_date ) {
										echo get_date_by_locale(date('Y-m-d H:i:s', $product_start_timestamp), 'span'); 
									}
									else {
										if ( defined( "ICL_LANGUAGE_CODE" ) && ICL_LANGUAGE_CODE === 'en') {
											$final_datetime = '<span class="day">' . date('M j{_}', $product_start_timestamp) . '</span><span class="year">' . date('Y', $product_start_timestamp) . '</span>';
										} else {
											$final_datetime = '<span class="day">' . date('d{_}/m', $product_start_timestamp) . '</span><span class="year">' . date('Y', $product_start_timestamp) . '</span>';
										}
										$final_datetime = preg_replace("/\{_\}/", sprintf( "-%s", $end_date), $final_datetime );
										echo $final_datetime;
									}
								} else {
									echo get_date_by_locale(date('Y-m-d H:i:s', $product_start_timestamp), 'span'); 
								}
							?>
						</div>
						<div class="text">
							<div class="position">
								<span class="svg-icon">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<path
											d="M8 1C4.9675 1 2.5 3.4675 2.5 6.5C2.5 9.4275 7.4285 14.6255 7.638 14.845C7.7325 14.9445 7.8635 15 8 15C8.0035 15 8.0075 15 8.011 15C8.1515 15 8.284 14.9345 8.3765 14.829L10.083 12.874C12.3505 10.0965 13.5 7.952 13.5 6.5C13.5 3.4675 11.0325 1 8 1ZM8 9C6.619 9 5.5 7.881 5.5 6.5C5.5 5.119 6.619 4 8 4C9.381 4 10.5 5.119 10.5 6.5C10.5 7.881 9.381 9 8 9Z"
											fill="#666666"></path>
									</svg>
								</span>
								<span class="txt">
									<?php echo get_product_location($event->ID); ?>
								</span>
							</div>
							<h3><a href="<?php echo get_the_permalink($event->ID); ?>">
									<?php echo get_the_title($event->ID); ?>
								</a>
							</h3>
							<a href="<?php echo get_the_permalink($event->ID); ?>" class="link w-red">
								<span class="txt"><?php _e('View detail', 'talentnet'); ?></span>
								<span class="icon-arrow-right-op2"></span>
							</a>
						</div>
						<div class="box-img">
							<a href="#">
								<?php 
									$product_event_thumbnail = get_field('event_thumbnail', $event->ID );
									if ( !empty( $product_event_thumbnail ) ) {
										$product_thumbnail_url = $product_event_thumbnail["sizes"]["medium"];
									}
									else {
										$product_thumbnail_id = get_post_thumbnail_id($event->ID);
										$product_thumbnail_url = !empty( $product_thumbnail_id ) ? wp_get_attachment_image_src( $product_thumbnail_id, 'medium' )[0] : "";
									}
								?>
								<div class="img">
									<img src="<?php echo esc_url( $product_thumbnail_url ); ?>" class="object-cover"
										alt="<?php echo esc_attr(get_the_title($event->ID)); ?>" data-ele-scale="">
								</div>
								<?php
									$product = wc_get_product($event->ID);
									$product_price = $product->get_price();
								?>
								<?php if ($product_price == "0"): ?>
									<span class="ticket">
										<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path
												d="M2.79922 3.59961H17.1992C17.6236 3.59961 18.0305 3.76818 18.3306 4.06824C18.6306 4.3683 18.7992 4.77526 18.7992 5.19961V7.35881C18.7992 7.5329 18.7424 7.70224 18.6375 7.84113C18.5325 7.98002 18.3851 8.08088 18.2176 8.12841C17.9396 8.20721 17.7308 8.29961 17.5916 8.40521C17.3452 8.59156 17.1454 8.83254 17.0079 9.1092C16.8704 9.38587 16.799 9.69066 16.7992 9.99961C16.7992 10.6504 17.11 11.2288 17.5912 11.594C17.7308 11.6996 17.9392 11.792 18.2176 11.8708C18.3851 11.9183 18.5325 12.0192 18.6375 12.1581C18.7424 12.297 18.7992 12.4663 18.7992 12.6404V14.7996C18.7992 15.224 18.6306 15.6309 18.3306 15.931C18.0305 16.231 17.6236 16.3996 17.1992 16.3996H2.79922C2.37487 16.3996 1.96791 16.231 1.66785 15.931C1.36779 15.6309 1.19922 15.224 1.19922 14.7996V12.6404C1.19922 12.4663 1.25601 12.297 1.36097 12.1581C1.46594 12.0192 1.61334 11.9183 1.78082 11.8708C2.05882 11.792 2.26762 11.6996 2.40682 11.594C2.65324 11.4077 2.85306 11.1667 2.99056 10.89C3.12806 10.6134 3.19948 10.3086 3.19922 9.99961C3.19953 9.6907 3.12817 9.38592 2.99074 9.10926C2.85331 8.8326 2.65357 8.5916 2.40722 8.40521C2.26762 8.29961 2.05922 8.20721 1.78082 8.12841C1.61334 8.08088 1.46594 7.98002 1.36097 7.84113C1.25601 7.70224 1.19922 7.5329 1.19922 7.35881V5.19961C1.19922 4.77526 1.36779 4.3683 1.66785 4.06824C1.96791 3.76818 2.37487 3.59961 2.79922 3.59961ZM6.79922 5.19961C6.58705 5.19961 6.38356 5.28389 6.23353 5.43392C6.0835 5.58395 5.99922 5.78744 5.99922 5.99961V6.79961C5.99922 7.01178 6.0835 7.21527 6.23353 7.36529C6.38356 7.51532 6.58705 7.59961 6.79922 7.59961C7.01139 7.59961 7.21488 7.51532 7.3649 7.36529C7.51493 7.21527 7.59922 7.01178 7.59922 6.79961V5.99961C7.59922 5.78744 7.51493 5.58395 7.3649 5.43392C7.21488 5.28389 7.01139 5.19961 6.79922 5.19961ZM6.79922 8.79961C6.58705 8.79961 6.38356 8.88389 6.23353 9.03392C6.0835 9.18395 5.99922 9.38744 5.99922 9.59961V10.3996C5.99922 10.6118 6.0835 10.8153 6.23353 10.9653C6.38356 11.1153 6.58705 11.1996 6.79922 11.1996C7.01139 11.1996 7.21488 11.1153 7.3649 10.9653C7.51493 10.8153 7.59922 10.6118 7.59922 10.3996V9.59961C7.59922 9.38744 7.51493 9.18395 7.3649 9.03392C7.21488 8.88389 7.01139 8.79961 6.79922 8.79961ZM6.79922 12.3996C6.58705 12.3996 6.38356 12.4839 6.23353 12.6339C6.0835 12.784 5.99922 12.9874 5.99922 13.1996V13.9996C5.99922 14.2118 6.0835 14.4153 6.23353 14.5653C6.38356 14.7153 6.58705 14.7996 6.79922 14.7996C7.01139 14.7996 7.21488 14.7153 7.3649 14.5653C7.51493 14.4153 7.59922 14.2118 7.59922 13.9996V13.1996C7.59922 12.9874 7.51493 12.784 7.3649 12.6339C7.21488 12.4839 7.01139 12.3996 6.79922 12.3996Z"
												fill="white"></path>
										</svg>
										<i class="txt"><?php echo __('Complimentary', 'talentnet'); ?></i>
									</span>
								<?php endif; ?>
							</a>
						</div>
						<div class="copy w-default">
							<div data-short-description="" data-name="des01" data-max-length="246">
								<div class="hidden" data-html="">
									<?php echo get_post_trimmed_excerpt($event, 25, '...'); ?>

								</div>
								<div data-copy="">
									<?php echo get_post_trimmed_excerpt($event, 25, '...'); ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</section>
<?php endif; ?>

<?php
$cart_id = get_the_ID();
$items = get_field('select_eshop', $cart_id);
if ($items) {
	?>
	<div class="panel panel-eshop">
		<div class="panel-heading">
			<div class="h2 w-medium">
				<?php _e('Upcoming workshops', 'talentnet'); ?>
			</div>
			<a href="<?php echo get_home_url(null, '/eshop'); ?>" title="Explore all eshop">
				<span>
					<?php _e('Explore all eshop', 'talentnet'); ?>
				</span>
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M9.33203 6.6665L14.6654 11.9998L9.33203 17.3332" stroke="currentColor" stroke-width="1.6"
						stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</a>
		</div>

		<div class="list">
			<?php foreach ($items as $item) { ?>
				<div class="item">
					<a href="<?php echo $item['call_to_action']; ?>">
						<img class="thumb" src="<?php echo $item['thumbnail']; ?>" alt="<?php echo $item['title']; ?>" />
					</a>
					<div>
						<p class="quick-info">
							<span class="category">
								<?php echo $item['category']; ?>
							</span>
						</p>

						<p class="title">
							<a href="<?php echo $item['call_to_action']; ?>" title="<?php echo $item['title']; ?>" target="_blank">
								<?php echo $item['title']; ?>
							</a>
						</p>

						<p class="desc">
							<?php echo $item['description']; ?>
						</p>

						<a href="<?php echo $item['call_to_action']; ?>" title="<?php _e('View detail', 'talentnet'); ?>"
							class="view-detail">
							<?php _e('View detail', 'talentnet'); ?>
							<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
								<path d="M9.33203 6.6665L14.6654 11.9998L9.33203 17.3332" stroke="currentColor" stroke-width="1.6"
									stroke-linecap="round" stroke-linejoin="round" />
							</svg>
						</a>
					</div>
				</div>
			<?php } ?>
		</div>

		<div class="panel-footing">
			<a href="<?php echo get_home_url(null, '/eshop'); ?>" title="<?php _e('Explore all eshop', 'talentnet'); ?>">
				<span>
					<?php _e('Explore all eshop', 'talentnet'); ?>
				</span>
				<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M9.33203 6.6665L14.6654 11.9998L9.33203 17.3332" stroke="currentColor" stroke-width="1.6"
						stroke-linecap="round" stroke-linejoin="round" />
				</svg>
			</a>
		</div>
	</div>
<?php } ?>
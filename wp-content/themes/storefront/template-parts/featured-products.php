<?php 
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'tax_query' => array(
            'relation' => 'AND',
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => 'featured',
                'operator' => 'IN',
            ),
        ),
    );
    $product_posts = get_posts($args);
?>
 <!-- ! product start -->
<section class="products mt-10 wow animate__animated animate__fadeInUp">
    <div class="container">
        <div class="section-title">
            <h2>Featured Products</h2>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
            <p>Hương thơm của cà phê sạch luôn thuần khiết, dễ chịu và đầy cuốn hút – nét riêng mà chỉ hạt cà phê nguyên chất mới mang lại. Trái lại, các loại ngũ cốc rang như bắp, đậu nành thường phảng phất mùi tanh nhẹ, tinh ý một chút bạn có thể nhận
                ra ngay.</p>
        </div>
        <div class="swiper mySwiper3 done">
            <div class="product-list swiper-wrapper">
                <?php foreach ($product_posts as $product_post) : ?>
                    <?php 
                        $product_item = wc_get_product($product_post->ID);
                        $hover_image = get_field('hover_image', $product_post->ID) ?: [];
                        $thumbnail_image = get_the_post_thumbnail_url( $product_post->ID );
                        $price = $product_item->get_price();
                        $regular_price = $product_item->get_regular_price();
                        $max_percent_sale_off = kinhho_calculate_sale_percent($product_item);
                    ?>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="<?php echo get_permalink($product_post->ID); ?>">
                                <img src="<?php echo $thumbnail_image; ?>" alt="" class="img1" />
                                <img src="<?php echo @$hover_image["url"]; ?>" alt="" class="img2" />
                            </a>
                        </div>
                        <div class="product-info" style="padding: 10px;">
                            <a href="<?php echo get_permalink($product_post->ID); ?>" class="product-title"><?php echo get_the_title($product_post->ID); ?></a>
                            <p class="product-desc"><?php echo wp_trim_words($product_post->post_excerpt, 10, "..."); ?></p>
                            <div class="product-prices">
                                <?php echo $product_item->get_price_html(); ?>
                            </div>
                            <?php if ($max_percent_sale_off !== 0) : ?>
                                <span class="product-discount">-<?php echo $max_percent_sale_off; ?>%</span>
                            <?php endif; ?>
                            <div class="product-links">
                                <a href="<?php echo get_home_url(null, '/cart?add-to-cart=' . $product_post->ID); ?>">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>
<!-- ! product end -->
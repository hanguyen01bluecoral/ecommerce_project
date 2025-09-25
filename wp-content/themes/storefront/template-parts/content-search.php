<?php

$featured_image = get_the_post_thumbnail_url( get_the_ID(), 'medium' );

?>
<a href="<?php echo get_permalink($product_post->ID); ?>">
<div class="result-product">
    <div class="result-product-img">
        <img src="<?php echo $featured_image; ?>" alt="<?php echo get_the_title(); ?>">
    </div>
    <div class="result-product-info">
        <h3 class="result-product-info__title"><?php echo get_the_title(); ?></h3>
        <p class="result-product-info__desc"><?php echo get_the_excerpt(); ?></p>
        <?php if (get_post_type() === 'product'): ?>
            <p class="result-product-info__price"><?php echo wc_get_product(get_the_ID())->get_price_html(); ?></p>
        <?php endif;?>
    </div>
</div>
</a>
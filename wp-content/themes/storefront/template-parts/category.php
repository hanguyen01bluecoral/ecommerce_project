<?php 
    $terms = get_terms(array(
        'taxonomy' => 'category',
        'hide_empty' => false,
        'exclude' => [29], // exclude blog
    ));
?>
<!-- category start -->
<section class="categories mt-10 wow animate__animated animate__fadeInUp">
    <div class="container">
        <div class="section-title">
            <h2>DANH MỤC SẢN PHẨM</h2>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh logo title">
            <p>Nguồn gốc thật, hương vị thật, đam mê thật. Mỗi giọt cà phê là lời cam kết về chất lượng tuyệt đối.</p>
        </div>

        <div class="category-list swiper mySwiper">
            <!-- <ul class="category-list"> -->
            <div class="swiper-wrapper">
                <?php foreach ($terms as $term) : ?>
                    <?php 
                        $featured_image = get_field('featured_image', $term) ?: [];
                    ?>
                    <div class="category-item swiper-slide">
                        <a href="<?php echo get_category_link($term->term_id); ?>">
                            <img src="<?php echo $featured_image["url"]; ?>" alt="" class="category-image" />
                </br>
                            <span class="category-title"><?php echo $term->name; ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- <div class="swiper-pagination"></div> -->
            <!-- </ul> -->
        </div>
    </div>
</section>
<!-- ! category end-->
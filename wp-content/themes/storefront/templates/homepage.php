<?php
/**
 * Template Name: Homepage v1
 */
get_header(); ?>

    <!-- ! modal dialog start -->
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-close">
                <i class="bi bi-x"></i>
            </div>
            <div class="modal-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/modal-dialog.jpg" alt="modal">
            </div>
            <div class="popup-wrapper">
                <div class="popup-content">
                    <div class="popup-title">
                        <h3>NEWSLETTER</h3>
                    </div>
                    <p class="popup-text">
                        Sign up to our newsletter and get exclusive deals you won find any where else straight to your inbox!
                    </p>
                    <?php echo do_shortcode('[fluentform id="3"]'); ?>
                </div>
            </div>
        </div>
    </div>
    <!-- ! modal dialog end -->

    <!-- ! slider start -->
    <section class="slider">
        <div class="slider-elements">
            <div class="slider-item fade">
                <div class="slider-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider/slider1.jpg" class="<?php echo get_template_directory_uri(); ?>/assets/images-fluid" alt="" />
                </div>
                <div class="container">
                    <div class="slide-content">
                        <p class="slider-title">THE REGAL COFFEE</p>
                        <h2 class="slider-heading"> Ra đời từ niềm đam mê và khát vọng của những con người đầy nhiệt huyết, mong muốn kiến tạo một chuẩn mực mới cho thị trường cà phê Việt Nam, vươn tầm thế giới.</h2>
                    </div>
                </div>
            </div>
            <div class="slider-item fade">
                <div class="slider-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider/slider2.jpg" class="<?php echo get_template_directory_uri(); ?>/assets/images-fluid" alt="" />
                </div>
                <div class="container">
                    <div class="slide-content">
                        <p class="slider-title">THE REGAL COFFEE</p>
                        <h2 class="slider-heading"> Ra đời từ niềm đam mê và khát vọng của những con người đầy nhiệt huyết, mong muốn kiến tạo một chuẩn mực mới cho thị trường cà phê Việt Nam, vươn tầm thế giới.</h2>
                    </div>
                </div>
            </div>
            <div class="slider-item fade">
                <div class="slider-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider/slider3.jpg" class="<?php echo get_template_directory_uri(); ?>/assets/images-fluid" alt="" />
                </div>
                <div class="container">
                    <div class="slide-content">
                        <p class="slider-title">THE REGAL COFFEE</p>
                        <h2 class="slider-heading"> Ra đời từ niềm đam mê và khát vọng của những con người đầy nhiệt huyết, mong muốn kiến tạo một chuẩn mực mới cho thị trường cà phê Việt Nam, vươn tầm thế giới.</h2>
                    </div>
                </div>
            </div>
            <div class="slider-buttons">
                <button onclick="plusSlide(-1)">
          <i class="bi bi-chevron-left"></i>
        </button>
                <button onclick="plusSlide(1)">
          <i class="bi bi-chevron-right"></i>
        </button>
            </div>
            <div class="slider-dots">
                <button class="slider-dot active" onclick="currentSlide(1)">
          <span></span>
        </button>
                <button class="slider-dot" onclick="currentSlide(2)">
          <span></span>
        </button>
                <button class="slider-dot" onclick="currentSlide(3)">
          <span></span>
        </button>
            </div>
        </div>
    </section>
    <!-- ! slider end -->

    <!-- ! policy start -->
    <section class="policy wow animate__animated animate__fadeInUp">
        <div class="container">
            <ul class="policy-list">
                <li class="policy-item">
                    <i class="bi bi-truck"></i>
                    <div class="policy-texts">
                        <strong>FREE DELIVERY</strong>
                        <span>From $59.89</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-headset"></i>
                    <div class="policy-texts">
                        <strong>SUPPORT 24/7</strong>
                        <span>Online 24 hours</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-arrow-clockwise"></i>
                    <div class="policy-texts">
                        <strong>30 DAYS RETURN</strong>
                        <span>Simply return it within 30 days</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-credit-card"></i>
                    <div class="policy-texts">
                        <strong>PAYMENT METHOD</strong>
                        <span>Secure Payment</span>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <!-- ! policy end -->

    <section class="container info">
        <div class="info-left">
            <div class="sp1">
                <div class="sp-content">
                    <h1>The Perfect Cup</h1>
                    <p>Một bản giao hưởng cân bằng – kết hợp hạt tuyển chọn, rang chuẩn mực, cho trải nghiệm mượt mà, tinh tế trong từng ngụm.</p>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/icon-sp1.png" alt="icon ly coffe">
            </div>
            <div class="sp1">
                <div class="sp-content">
                    <h1>THE MOKA POT</h1>
                    <p>Hương vị đậm đà, cô đặc, dành riêng cho những ai yêu thích sự mạnh mẽ và truyền thống Ý trong từng shot cà phê</p>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp2.png" alt="icon ly coffe">
            </div>
            <div class="sp1">
                <div class="sp-content">
                    <h1>SUPREME BEANS</h1>
                    <p>Tuyển chọn những lô hạt đặc sản, đạt chuẩn cao nhất về hương thơm, độ ngọt và hậu vị – nền tảng của mọi công thức cà phê tinh tế.</p>
                </div>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp3.png" alt="icon ly coffe">
            </div>
        </div>
        <div class="info-mid">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp-1.jpg" alt="hinh anh san pham">
        </div>
        <div class="info-right">
            <div class="sp1">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp4.png" alt="icon ly coffe">
                <div class="sp-content">
                    <h1>THE COFEE MACHINE</h1>
                    <p>Được rang và tinh chỉnh phù hợp máy pha hiện đại, đảm bảo chiết xuất chuẩn, ổn định, làm nổi bật trọn vẹn hương vị tự nhiên của hạt.</p>
                </div>
            </div>
            <div class="sp1">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp5.png" alt="icon ly coffe">
                <div class="sp-content">
                    <h1>FRENCH PRESS</h1>
                    <p>Tận hưởng cà phê nguyên bản, giàu thể chất, tròn vị nhờ phương pháp ép thủ công, giữ trọn dầu cà phê và hương tự nhiên.</p>
                </div>
            </div>
            <div class="sp1">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sp6.png" alt="icon ly coffe">
                <div class="sp-content">
                    <h1>COFFEE TO GO</h1>
                    <p>Phù hợp gu năng động – nhanh, gọn nhưng vẫn đậm chất cà phê thật, tiện lợi cho mọi khoảnh khắc bận rộn.</p>
                </div>
            </div>
        </div>
    </section>

    <?php 
        $terms = get_terms(array(
            'taxonomy' => 'category',
            'hide_empty' => false,
        ));
    ?>
    <!-- category start -->
    <section class="categories mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>All Categories</h2>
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
                                <a href="/single-product.html">
                                    <img src="<?php echo $thumbnail_image; ?>" alt="" class="img1" />
                                    <img src="<?php echo @$hover_image["url"]; ?>" alt="" class="img2" />
                                </a>
                            </div>
                            <div class="product-info">
                                <a href="<?php echo get_permalink($product_item->ID); ?>" class="product-title"><?php echo get_the_title($product_post->ID); ?></a>
                                <p><?php echo $product_post->post_excerpt; ?></p>
                                <div class="product-prices">
                                    <strong class="new-price"><?php echo wc_price($product_item->get_price()); ?></strong>
                                </div>
                                <?php if ($max_percent_sale_off !== 0) : ?>
                                    <span class="product-discount">-<?php echo $max_percent_sale_off; ?>%</span>
                                <?php endif; ?>
                                <div class="product-links">
                                    <a href="<?php echo get_home_url(null, '/cart?add-to-cart=' . get_the_ID()); ?>">
                                        <i class="bi bi-basket-fill"></i>
                                    </a>
                                    <a href="#">
                                        <i class="bi bi-eye-fill"></i>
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

    <!-- ! campaigns start -->
    <section class="campaigns mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="campaigns-wrapper">
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        Fashion Month <br /> Ready in Capital <br /> Shop
                    </h3>
                    <p class="campaing-desc">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit dolor
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        Fashion Month <br /> Ready in Capital <br /> Shop
                    </h3>
                    <p class="campaing-desc">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit dolor
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
            </div>
            <div class="campaigns-wrapper">
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        Fashion Month <br /> Ready in Capital <br /> Shop
                    </h3>
                    <p class="campaing-desc">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit dolor
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        Fashion Month <br /> Ready in Capital <br /> Shop
                    </h3>
                    <p class="campaing-desc">
                        Lorem ipsum dolor sit amet consectetur adipiscing elit dolor
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
            </div>
        </div>
    </section>
    <!-- ! campaigns end -->

    <?php 
        $posts = get_posts(array(
            'post_type' => 'post',
            'posts_per_page' => 6,
            'post_status' => 'publish',
        ));
    ?>
    <!-- ! blogs start  -->
    <section class="blogs wow mt-10 animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>TIN TỨC</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
                <p>Cà phê sạch được hiểu đơn giản là loại cà phê được tạo ra từ 100% cà phê, không trộn lẫn bất kỳ loại hương liệu, hóa chất hay tạp chất nào khác.</p>
            </div>
            <ul class="blog-list">
                <?php foreach ($posts as $post_item) : ?>
                    <?php
                        $featured_image = get_the_post_thumbnail_url( $post_item, 'thumbnail' );
                    ?>
                    <li class="blog-item">
                        <a href="<?php echo get_permalink($post_item->ID); ?>" class="blog-image">
                            <img src="<?php echo $featured_image; ?>" alt="" />
                        </a>
                        <div class="blog-info">
                            <div class="blog-info-top">
                                <span><?php echo get_the_date('d F, Y', $post_item->ID); ?></span> -
                                <span>0 Comments</span>
                            </div>
                            <div class="blog-info-center">
                                <a href="<?php echo get_permalink($post_item->ID); ?>"><?php echo get_the_title($post_item->ID); ?></a>
                            </div>
                            <div class="blog-info-bottom">
                                <a href="<?php echo get_permalink($post_item->ID); ?>">Read More</a>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
    <!-- ! blogs end -->

    <!-- ! brands start  -->
    <section class="brands mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>Thương hiệu của chúng tôies</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh logo title">
                <p>THE REGAL COFFEE được xây với niềm đam mê của những thành viên sáng lập với đầy nhiệt huyết và quyết tâm tạo dựng một đế chế trên thị trường cà phê ở Việt Nam và trên thế giới.</p>
            </div>
            <ul class="brand-list swiper mySwiper1">
                <div class="swiper-wrapper">
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand1.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand2.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand3.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand4.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand5.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand6.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand4.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand5.png" alt="" />
                        </a>
                    </li>
                    <li class="brand-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/brands/brand6.png" alt="" />
                        </a>
                    </li>
                </div>
            </ul>
        </div>
    </section>
    <!-- ! brands end  -->

    <!-- ! campaign single start -->
    <section class="campaign-single mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="campaign-wrapper">
                <h2>New Season Sale</h2>
                <strong>40% OFF</strong>
                <span></span>
                <a href="/shop" class="btn1 btn-lg">
                    SHOP NOW
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- ! campaign single end -->

    <!--FAQ-->
    <section class="FAQ mt-10 container wow animate__animated animate__fadeInUp">
        <div class="FAQ-heading">
            <h1>
                Câu hỏi thường gặp
            </h1>
            <p>Chúng tôi đã tổng hợp những câu hỏi phổ biến nhất giúp bạn hiểu rõ hơn về quyền lợi, cách sử dụng và quy trình hỗ trợ khi gặp sự cố trên đường. Luôn sẵn sàng đồng hành cùng bạn 24/7, mọi lúc – mọi nơi.</p>
        </div>

        <div class="FAQ-content">
            <div class="ko-faq-accordion">
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">What does LOREM mean?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Where can I subscribe to your newsletter?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Where can I edit my billing and shipping address?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Can I order a free sample copy of a magazine?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Are unsold magazines sent back to the publisher?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Where can I find your disclaimer and privacy policy?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer();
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
                        <h3>SALE OFF 50%</h3>
                    </div>
                    <p class="popup-text">
                       Ngày 20 / 10 này giảm giá các mặt hàng lên đến 50%. Nhanh tay mua hàng ngay thôi nào </p>
                    <!-- <?php echo do_shortcode('[fluentform id="3"]'); ?> -->
                    <div class="hero connect-page">
                    <div class="">
                        <div class="hero-body">
                        <div class="campaign campaign-0">
                            <div class="counter timer">
                            <span class="title">Còn lại</span>
                            <div class="counter-boxes">
                                <div class="count-box">
                                <h1 class="value day">0</h1>
                                <span>Days</span>
                                </div>
                                <div class="count-box">
                                <h1 class="value hour">0</h1>
                                <span>Hours</span>
                                </div>
                                <div class="count-box">
                                <h1 class="value minute">0</h1>
                                <span>Minutes</span>
                                </div>
                                <div class="count-box">
                                <h1 class="value second">0</h1>
                                <span>Seconds</span>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>

                    <div>
                        <a href="https://ndh.201.bluecoral.vn/shop/" class="btn1 btn-primary4">Mua Ngay</a>
                    </div>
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
    <?php get_template_part('template-parts/policy'); ?>

    <section class="container info wow animate__animated animate__fadeInUp">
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

    <?php get_template_part('template-parts/category', ''); ?>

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
                <h2>SẢN PHẨM NỔI BẬT</h2>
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

    <!-- Coupon -->
     <section class="block-coupon wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>KHUYẾN MÃI</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
                <p>Cà phê sạch được hiểu đơn giản là loại cà phê được tạo ra từ 100% cà phê, không trộn lẫn bất kỳ loại hương liệu, hóa chất hay tạp chất nào khác.</p>
            </div>
            <div class="block-coupon-items">
                <div class="coupon-items">
                    <div class="vien-trai">
                        <span class="vien-trai-0"></span>
                        <span class="vien-trai-2"></span>
                        <span class="vien-trai-3"></span>
                        <span class="vien-trai-4"></span>
                        <span class="vien-trai-5"></span>
                    </div>
                    <div class="coupon-content">
                        <p>free100k</p>
                        <p class="coupon-des">sử dụng để giảm giá 100.000đ cho tất cả các mặt hàng</p>
                    </div>
                    <div class="vien-phai">
                        <span class="vien-phai-0"></span>
                        <span class="vien-phai-2"></span>
                        <span class="vien-phai-3"></span>
                        <span class="vien-phai-4"></span>
                        <span class="vien-phai-5"></span>
                    </div>
                </div>
                <div class="coupon-items">
                    <div class="vien-trai">
                        <span class="vien-trai-0"></span>
                        <span class="vien-trai-2"></span>
                        <span class="vien-trai-3"></span>
                        <span class="vien-trai-4"></span>
                        <span class="vien-trai-5"></span>
                    </div>
                    <div class="coupon-content">
                        <p>coffee50k</p>
                        <p class="coupon-des">sử dụng để giảm giá 50.000đ cho tất cả các mặt hàng</p>
                    </div>
                    <div class="vien-phai">
                        <span class="vien-phai-0"></span>
                        <span class="vien-phai-2"></span>
                        <span class="vien-phai-3"></span>
                        <span class="vien-phai-4"></span>
                        <span class="vien-phai-5"></span>
                    </div>
                </div>
                <div class="coupon-items">
                    <div class="vien-trai">
                        <span class="vien-trai-0"></span>
                        <span class="vien-trai-2"></span>
                        <span class="vien-trai-3"></span>
                        <span class="vien-trai-4"></span>
                        <span class="vien-trai-5"></span>
                    </div>
                    <div class="coupon-content">
                        <p>coffee0909</p>
                        <p class="coupon-des">sử dụng để giảm giá 10% cho tất cả các mặt hàng</p>
                    </div>
                    <div class="vien-phai">
                        <span class="vien-phai-0"></span>
                        <span class="vien-phai-2"></span>
                        <span class="vien-phai-3"></span>
                        <span class="vien-phai-4"></span>
                        <span class="vien-phai-5"></span>
                    </div>
                </div>
                <div class="coupon-items">
                    <div class="vien-trai">
                        <span class="vien-trai-0"></span>
                        <span class="vien-trai-2"></span>
                        <span class="vien-trai-3"></span>
                        <span class="vien-trai-4"></span>
                        <span class="vien-trai-5"></span>
                    </div>
                    <div class="coupon-content">
                        <p>MÃ GIẢM GIÁ</p>
                    </div>
                    <div class="vien-phai">
                        <span class="vien-phai-0"></span>
                        <span class="vien-phai-2"></span>
                        <span class="vien-phai-3"></span>
                        <span class="vien-phai-4"></span>
                        <span class="vien-phai-5"></span>
                    </div>
                </div>
            </div>
        </div>
     </section>

    <!-- ! campaigns start -->
    <section class="campaigns mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="campaigns-wrapper">
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        CÁCH PHA CÀ PHÊ <br /> MANG ĐẬM HƯƠNG VỊ <br /> CỔ XƯA
                    </h3>
                    <p class="campaing-desc">
                        Tách cà phê đậm vị mà bạn đang thưởng thức, chính là kết quả của những nỗ lực không ngừng nghỉ của The Regal trong hơn nửa thế kỉ qua.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            Xem ngay
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
                <div class="campaign-item">
                    <h3 class="campaign-title">
                         HÀNH TRÌNH <br /> CỦA TÁCH CÀ PHÊ <br /> ĐẬM VỊ
                    </h3>
                    <p class="campaing-desc">
                         Tách cà phê đậm vị mà bạn đang thưởng thức, chính là kết quả của những nỗ lực không ngừng nghỉ của The Regal trong hơn nửa thế kỉ qua.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
           Xem ngay
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
            </div>
            <div class="campaigns-wrapper">
                <div class="campaign-item">
                    <h3 class="campaign-title">
                         GIỮ GÌN ĐẶC TÍNH <br /> THƯỢNG HẠNG CỦA <br /> HẠT CÀ PHÊ
                    </h3>
                    <p class="campaing-desc">
                        Trân trọng giá trị truyền thống và giữ gìn đặc tính thượng hạng của hạt cà phê, hầu hết các công đoạn trong quy trình sản xuất đều được Phúc Long thực hiện thủ công. Tất cả được tuân thủ nghiêm ngặt đòi hỏi sự hoàn hảo từ bước khởi đầu.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            Xem ngay
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        TÔN TRỌNG <br /> NGUYÊN BẢN CHO TÁCH <br /> CÀ PHÊ ĐẬM VỊ
                    </h3>
                    <p class="campaing-desc">
                        The Regal sẽ luôn luôn đồng hành cùng bạn trên hành trình tìm kiếm những hạt cà phê ngon nhất, rang chúng cho đến mức hoàn hảo.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            Xem ngay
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
                                <span><?php echo get_the_date('d M, Y', $post_item->ID); ?></span> -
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
                <h2>ĐỐI TÁC CỦA CHÚNG TÔI</h2>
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
           <div class="campaign-wrapper" style="text-align: center;">
                <h2>The Regal Coffee</h2>
                <strong>MANG TINH HOA VÀ TÌNH YÊU CÀ PHÊ VIỆT VỀ NHÀ</strong>
                <span></span>
                <a href="#" class="btn1 btn-lg">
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
                    <div class="ko-accordion-item-header">Quán mở cửa vào thời gian nào?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Quán mở cửa từ 7:00 sáng – 11:00 tối tất cả các ngày trong tuần.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Cà phê bột của tiệm có nguồn gốc từ đâu?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Cà phê được chọn lọc từ các vùng trồng nổi tiếng như Buôn Ma Thuột, Cầu Đất, Gia Lai… đảm bảo 100% hạt cà phê nguyên chất, rang xay trực tiếp.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Tôi nên chọn loại cà phê nào để pha phin/pha máy?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Pha phin: Chọn Robusta hoặc phối trộn Arabica – Robusta đậm vị, thơm lâu.
                                                                Pha máy (Espresso): Ưu tiên Arabica hoặc blend Arabica – Robusta có vị cân bằng.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Tiệm có nhận xay cà phê theo yêu cầu không?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Có, bạn có thể chọn độ mịn/xay theo cách pha: phin, moka, espresso, cold brew…</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Cách bảo quản cà phê bột tốt nhất?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Nên bảo quản trong túi/ hộp kín, để nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp. Sau khi mở gói, dùng tốt nhất trong vòng 1 tháng để giữ hương vị.</p>
                    </div>
                </div>
                <div class="ko-accordion-item">
                    <div class="ko-accordion-item-header">Cà phê bột để được bao lâu?</div>
                    <div class="ko-accordion-item-body">
                        <p class="ko-accordion-item-body-content">Nếu chưa mở gói, hạn sử dụng 6 – 12 tháng tùy loại. Sau khi mở, nên dùng hết trong 1 – 2 tháng.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php get_footer();
<?php
/**
 * Template Name: Homepage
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
                    <form class="popup-form">
                        <input type="text" placeholder="Enter Email Address Here">
                        <button class="btn1 btn-primary1">SUBSCRIBE</button>
                        <label>
              <input type="checkbox">
              <span>Don't show this popup again</span>
            </label>
                    </form>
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
                        <strong>MIỄN PHÍ VẬN CHUYỂN</strong>
                        <span>Từ 500.00đ</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-headset"></i>
                    <div class="policy-texts">
                        <strong>HỖ TRỢ 24/7</strong>
                        <span>Online 24 hours</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-arrow-clockwise"></i>
                    <div class="policy-texts">
                        <strong>TRẢ HÀNG TRONG 15 NGÀY</strong>
                        <span>Chỉ cần hoàn hàng trong 15 ngày</span>
                    </div>
                </li>
                <li class="policy-item">
                    <i class="bi bi-credit-card"></i>
                    <div class="policy-texts">
                        <strong>THANH TOÁN ONLINE</strong>
                        <span>Hỗ trợ nhiều hình thức thanh toán</span>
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

    <!-- ! category start -->
    <section class="categories mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>Danh Mục Sản Phẩm</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh logo title">
                <p>Nguồn gốc thật, hương vị thật, đam mê thật. Mỗi giọt cà phê là lời cam kết về chất lượng tuyệt đối.</p>
            </div>

            <div class="category-list swiper mySwiper">
                <!-- <ul class="category-list"> -->
                <div class="swiper-wrapper">
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories1.png" alt="" class="category-image" />
                            <span class="category-title">Smartphone</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories2.png" alt="" class="category-image" />
                            <span class="category-title">Watches</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories3.png" alt="" class="category-image" />
                            <span class="category-title">Electronics</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories4.png" alt="" class="category-image" />
                            <span class="category-title">Furnitures</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories5.png" alt="" class="category-image" />
                            <span class="category-title">Collections</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories6.png" alt="" class="category-image" />
                            <span class="category-title">Fashion</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories4.png" alt="" class="category-image" />
                            <span class="category-title">Furnitures</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories5.png" alt="" class="category-image" />
                            <span class="category-title">Collections</span>
                        </a>
                    </div>
                    <div class="category-item swiper-slide">
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/categories/categories6.png" alt="" class="category-image" />
                            <span class="category-title">Fashion</span>
                        </a>
                    </div>

                </div>
                <!-- <div class="swiper-pagination"></div> -->
                <!-- </ul> -->
            </div>
        </div>
    </section>
    <!-- ! category end-->

    <!-- ! product start -->
    <section class="products mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>Sản Phẩm Mới</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
                <p>Hương thơm của cà phê sạch luôn thuần khiết, dễ chịu và đầy cuốn hút – nét riêng mà chỉ hạt cà phê nguyên chất mới mang lại. Trái lại, các loại ngũ cốc rang như bắp, đậu nành thường phảng phất mùi tanh nhẹ, tinh ý một chút bạn có thể nhận
                    ra ngay.</p>
            </div>
            <div class="swiper mySwiper3 done">
                <div class="product-list swiper-wrapper">
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="img1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="img2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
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
                        CÁCH PHA CÀ PHÊ <br /> MANG ĐẬM HƯƠNG <br /> VỊ CỔ XƯA
                    </h3>
                    <p class="campaing-desc">
                        Tách cà phê đậm vị mà bạn đang thưởng thức, chính là kết quả của những nỗ lực không ngừng nghỉ của The Regal trong hơn nửa thế kỉ qua.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
                <div class="campaign-item">
                    <h3 class="campaign-title">
                        HÀNH TRÌNH  <br /> CỦA TÁCH CÀ PHÊ <br /> ĐẬM VỊ
                    </h3>
                    <p class="campaing-desc">
                        Tách cà phê đậm vị mà bạn đang thưởng thức, chính là kết quả của những nỗ lực không ngừng nghỉ của The Regal trong hơn nửa thế kỉ qua.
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
                        GIỮ GÌN ĐẶC TÍNH <br /> THƯỢNG HẠNG CỦA <br /> HẠT CÀ PHÊ
                    </h3>
                    <p class="campaing-desc">
                        Trân trọng giá trị truyền thống và giữ gìn đặc tính thượng hạng của hạt cà phê, hầu hết các công đoạn trong quy trình sản xuất đều được Phúc Long thực hiện thủ công. Tất cả được tuân thủ nghiêm ngặt đòi hỏi sự hoàn hảo từ bước khởi đầu.
                    </p>
                    <a href="#" class="btn1 btn-primary1">
            View All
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
            View All
            <i class="bi bi-arrow-right"></i>
          </a>
                </div>
            </div>
        </div>
    </section>
    <!-- ! campaigns end -->

    <!-- ! product start -->
    <section class="products mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>Sản Phẩm Nổi Bật</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
                <p>Hương thơm của cà phê sạch luôn thuần khiết, dễ chịu và đầy cuốn hút – nét riêng mà chỉ hạt cà phê nguyên chất mới mang lại. Trái lại, các loại ngũ cốc rang như bắp, đậu nành thường phảng phất mùi tanh nhẹ, tinh ý một chút bạn có thể nhận
                    ra ngay.</p>
            </div>
            <div class="swiper mySwiper3 done">
                <div class="product-list swiper-wrapper">
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="product-item swiper-slide">
                        <div class="product-image">
                            <a href="/single-product.html">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/1.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images1" />
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/products/product1/2.png" alt="" class="<?php echo get_template_directory_uri(); ?>/assets/images2" />
                            </a>
                        </div>
                        <div class="product-info">
                            <a href="#" class="product-title"> Analogue Resin Strap </a>
                            <ul class="product-star">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="product-prices">
                                <strong class="new-price">$108.00</strong>
                                <span class="old-price">$165</span>
                            </div>
                            <span class="product-discount"> -17% </span>
                            <div class="product-links">
                                <a href="#">
                                    <i class="bi bi-basket-fill"></i>
                                </a>
                                <button>
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                                <a href="#">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <a href="#">
                                    <i class="bi bi-share-fill"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>
    <!-- ! product end -->

    <!-- ! blogs start  -->
    <section class="blogs wow mt-10 animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>TIN TỨC</h2>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/title-separator.png" alt="hinh anh caffe">
                <p>Cà phê sạch được hiểu đơn giản là loại cà phê được tạo ra từ 100% cà phê, không trộn lẫn bất kỳ loại hương liệu, hóa chất hay tạp chất nào khác.</p>
            </div>
            <ul class="blog-list">
                <li class="blog-item">
                    <a href="blog.html" class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog1.jpg" alt="" />
                    </a>
                    <div class="blog-info">
                        <div class="blog-info-top">
                            <span>25 Feb, 2021</span> -
                            <span>0 Comments</span>
                        </div>
                        <div class="blog-info-center">
                            <a href="blog.html"> Aliquam hendrerit mi metus </a>
                        </div>
                        <div class="blog-info-bottom">
                            <a href="blog.html">Read More</a>
                        </div>
                    </div>
                </li>
                <li class="blog-item">
                    <a href="blog.html" class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog2.jpg" alt="" />
                    </a>
                    <div class="blog-info">
                        <div class="blog-info-top">
                            <span>25 Feb, 2021</span> -
                            <span>0 Comments</span>
                        </div>
                        <div class="blog-info-center">
                            <a href="blog.html"> Aliquam hendrerit mi metus </a>
                        </div>
                        <div class="blog-info-bottom">
                            <a href="blog.html">Read More</a>
                        </div>
                    </div>
                </li>
                <li class="blog-item">
                    <a href="blog.html" class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog3.jpg" alt="" />
                    </a>
                    <div class="blog-info">
                        <div class="blog-info-top">
                            <span>25 Feb, 2021</span> -
                            <span>0 Comments</span>
                        </div>
                        <div class="blog-info-center">
                            <a href="blog.html"> Aliquam hendrerit mi metus </a>
                        </div>
                        <div class="blog-info-bottom">
                            <a href="blog.html">Read More</a>
                        </div>
                    </div>
                </li>
                <li class="blog-item">
                    <a href="blog.html" class="blog-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/blogs/blog3.jpg" alt="" />
                    </a>
                    <div class="blog-info">
                        <div class="blog-info-top">
                            <span>25 Feb, 2021</span> -
                            <span>0 Comments</span>
                        </div>
                        <div class="blog-info-center">
                            <a href="blog.html"> Aliquam hendrerit mi metus </a>
                        </div>
                        <div class="blog-info-bottom">
                            <a href="blog.html">Read More</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <!-- ! blogs end -->

    <!-- ! brands start  -->
    <section class="brands mt-10 wow animate__animated animate__fadeInUp">
        <div class="container">
            <div class="section-title">
                <h2>Thương Hiệu Của Chúng Tôi</h2>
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
<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 *
 * @package storefront
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css" />
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/custom/main.css" />
<!-- !Glide.js Css CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Glide.js/3.6.0/css/glide.core.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">


<?php wp_head(); ?>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-N84636E95C"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-N84636E95C');
</script>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<?php do_action( 'storefront_before_site' ); ?>

 <!-- ! header start -->
    <header>
        <div class="global-notification">
            <div class="container">
                <p>
                    GIẢM GIÁ 20/10 CHO TẤT CẢ CÁC SẢN PHẨM - LÊN TỚI 50%! <a href="shop.html">MUA NGAY</a>
                </p>
            </div>
        </div>
        <div class="header-row">
            <div class="container">
                <div class="header-wrapper">
                    <div class="header-mobile">
                        <i class="bi bi-list" id="btn-menu"></i>
                    </div>
                    <div class="header-left">
                        <a href="/" class="logo">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/logo-1176x800-1.png" alt="hinh anh logo">
                        </a>
                    </div>
                    <div class="header-center" id="sidebar">
                        <nav class="navigation">
                            <ul class="menu-list">
                                <li class="menu-list-item">
                                    <a href="/" class="menu-link active">Trang chủ</a>
                                </li>
                                <li class="menu-list-item megamenu-wrapper">
                                    <a href="/shop" class="menu-link">Sản Phẩm</a>
                                </li>
                                <li class="menu-list-item">
                                    <a href="/blog" class="menu-link">Tin Tức</a>
                                </li>
                                <li class="menu-list-item">
                                    <a href="/contact" class="menu-link">Liên Hệ</a>
                                </li>
                                <li class="menu-list-item">
                                    <a href="/about" class="menu-link">Giới thiệu</a>
                                </li>
                            </ul>
                        </nav>
                        <i class="bi-x-circle" id="close-sidebar"></i>
                    </div>
                    <div class="header-right">
                        <div class="header-right-links">
                            <!-- <a href="/my-account">
                                <i class="bi bi-person"></i>
                            </a> -->
                            <button class="search-button">
                                <i class="bi bi-search"></i>
                            </button>
                            <div class="header-cart">
                                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-cart-link">
                                    <i class="bi bi-bag"></i>
                                    <span class="header-cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                                </a>
                            </div>

                            <div class="menu-item gtranslate-item">
                                 <?php echo do_shortcode('[gtranslate]'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ! header end -->

    <!-- ! modal search start -->
    <div class="modal-search">
        <div class="modal-wrapper">
            <h3 class="modal-title">Tìm Kiếm Sản Phẩm</h3>
            <p class="modal-text">
                Bắt đầu tìm kiếm mọi thứ bạn muốn ở đây !
            </p>
            <form action="/">
                <div class="search">
                    <input type="text" placeholder="Search a product" name="s"/>
                    <button type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
            <div class="search-result">
                <div class="search-heading">
                    <!-- <h3>RESULT FROM PRODUCT</h3> -->
                </div>
                <div class="results">
                    
                </div>
            </div>
            <i class="bi bi-x-circle" id="close-modal-search"></i>
        </div>
    </div>
    <!-- ! modal search end -->
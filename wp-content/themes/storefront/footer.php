<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package storefront
 */

?>


<!-- ! footer start -->
    <section class="footer wow animate__animated animate__fadeInUp">
        <div class="subscribe-contact-row">
            <div class="container">
                <div class="subscribe-contact-wrapper">
                    <div class="subscribe-wrapper">
                        <div class="footer-subscribe">
                            <div class="footer-subscribe-top">
                                <h3 class="subscribe-title">
                                     Nhận email của chúng tôi để biết thông tin về các mặt hàng mới, giảm giá và nhiều hơn nữa.
                                </h3>
                                <p class="subscribe-desc">
                                      Chúng tôi sẽ gửi cho bạn một phiếu giảm giá trị giá 30.000đ cho đơn hàng đầu tiên trị giá trên 200.000 đồng.
                                </p>
                            </div>
                            <div class="footer-subscribe-bottom">
                                <?php echo do_shortcode('[fluentform id="3"]'); ?>
                                <!-- <form>
                                    <input type="text" placeholder="enter your email addres" />
                                    <button class="btn">Subscribe</button>
                                </form> -->
                                <p class="privacy-text">
                                    By subscribing you agree to our
                                    <a href="#">Terms & Conditions and Privacy & Cookies Policy.</a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="contact-wrapper">
                        <div class="footer-contact-top">
                            <h3 class="contact-title">Cần giúp đỡ? <br> (+84) 039 920 6789
                            </h3>
                            <p class="contact-desc">Chúng tôi mở cửa từ 8:00am – 23:00pm
                            </p>
                        </div>
                        <div class="footer-contact-bottom">
                            <div class="download-app">
                                <a href="#">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/app-store.png" alt="">
                                </a>
                                <a href="#">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/google-play.png" alt="">
                                </a>
                            </div>
                            <p class="privacy-text">
                                <strong>Shopping App:</strong> Try our View in Your Room feature, manage registries and save payment info.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="widgets-row">
            <div class="container">
                <div class="footer-widgets">
                    <div class="brand-info">
                        <div class="footer-logo">
                            <a href="/" class="logo">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/avatars/logo-1176x800-1.png" alt="hinh anh logo">
                            </a>
                        </div>
                        <div class="footer-desc">
                           <p>Trụ sở chính: Công ty Cổ Phần The Regal Coffee - ĐKKD: 0316 871719 do sở KHĐT TPHCM cấp lần đầu ngày 21/05/2021</p>
                        </div>
                        <div class="footer-contact">
                            <p>
                                <a href="tel:123456789">(+84) 039 920 6789</a> -
                                <a href="mailto:info@example.com">info@example.com</a>
                            </p>
                        </div>
                    </div>
                    <div class="widget-nav-menu">
                        <h4>Thông Tin</h4>
                        <ul class="menu-list">
                            <li>
                                <a href="https://ndh.201.bluecoral.vn/about/">Về chúng tôi</a>
                            </li>
                            <li>
                                <a href="https://ndh.201.bluecoral.vn/huong-dan-mua-hang/">Hướng dẫn mua hàng</a>
                            </li>
                            <li>
                                <a href="https://ndh.201.bluecoral.vn/blog/">Tin tức</a>
                            </li>
                            <li>
                                <a href="https://ndh.201.bluecoral.vn/shop/">Cửa Hàng</a>
                            </li>
                            <li>
                                <a href="https://ndh.201.bluecoral.vn/contact-us/">Liên Hệ</a>
                            </li>
                        </ul>
                    </div>
                    <div class="widget-nav-menu">
                        <h4>Cá Nhân</h4>
                        <ul class="menu-list">
                            <li>
                                <a href="#">Đăng nhập</a>
                            </li>
                            <li>
                                <a href="#">Đăng ký</a>
                            </li>
                            <li>
                                <a href="#">Giỏ hàng</a>
                            </li>
                        </ul>
                    </div>
                    <div class="widget-nav-menu">
                        <h4>Sản phẩm</h4>
                        <ul class="menu-list">
                            <li>
                                <a href="#">Robusta</a>
                            </li>
                            <li>
                                <a href="#">Arabica</a>
                            </li>
                            <li>
                                <a href="#">Anfarm Cầu Đất</a>
                            </li>
                            <li>
                                <a href="#">Cold Bue</a>
                            </li>
                            <li>
                                <a href="#">Pha phin giấy</a>
                            </li>
                        </ul>
                    </div>
                    <div class="widget-nav-menu">
                        <h4>Danh Mục</h4>
                        <ul class="menu-list">
                            <li>
                                <a href="#">Coffee bột</a>
                            </li>
                            <li>
                                <a href="#">Coffee hoà tan</a>
                            </li>
                            <li>
                                <a href="#">Robusta</a>
                            </li>
                            <li>
                                <a href="#">Arabica</a>
                            </li>
                            <li>
                                <a href="#">Cà phê pha phin giấy</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-row">
            <div class="copyright-row">
                <div class="container">
                    <div class="footer-copyright">
                        <div class="site-copyright">
                            <p>
                                Copyright 2025 © E-Commerce Theme. All right reserved. Powered By Nguyen Dinh Ha.
                            </p>
                        </div>
                        <a href="#">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/footer/cards.png" alt="">
                        </a>
                        <div class="footer-menu">
                            <ul class="footer-menu-list">
                                <li class="list-item">
                                    <a href="https://ndh.201.bluecoral.vn/privacy-policy/">Chính sách bảo mật</a>
                                </li>
                                <li class="list-item">
                                    <a href="https://ndh.201.bluecoral.vn/chinh-sach-van-van-chuyen/">Chính sách vận chuyển</a>
                                </li>
                                <li class="list-item">
                                    <a href="https://ndh.201.bluecoral.vn/chinh-sach-hoan-tra/">Chính sách hoàn trả</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ! footer end -->

    <!-- scripts start -->
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/custom/main.js" type="module"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/custom/slider.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@glidejs/glide"></script>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/custom/glide.js" type="module"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
       <script src="https://pbutcher.uk/flipdown/js/flipdown/flipdown.js"></script>
    <!-- scripts end -->

<?php wp_footer(); ?>

<script>
    function setupCountdown(campaignSelector, startTimeMillis, endTimeMillis) {
  var second = 1000;
  var minute = second * 60;
  var hour = minute * 60;
  var day = hour * 24;

  function calculateRemaining() {
    var now = new Date().getTime();
    return now >= startTimeMillis && now < endTimeMillis ? endTimeMillis - now : 0;
  }

  var didRefresh = false;
  var previousGap = calculateRemaining();

  function countdown() {
    var gap = calculateRemaining();
    var shouldRefresh = (previousGap > day && gap <= day) || (previousGap > 0 && gap === 0);

    previousGap = gap;

    var textDay = Math.floor(gap / day);
    var textHour = Math.floor((gap % day) / hour);
    var textMinute = Math.floor((gap % hour) / minute);
    var textSecond = Math.floor((gap % minute) / second);

    if (document.querySelector(campaignSelector + ' .timer')) {
      document.querySelector(campaignSelector + ' .day').innerText = textDay;
      document.querySelector(campaignSelector + ' .hour').innerText = textHour;
      document.querySelector(campaignSelector + ' .minute').innerText = textMinute;
      document.querySelector(campaignSelector + ' .second').innerText = textSecond;
    }

    if (shouldRefresh && !didRefresh) {
      didRefresh = true;
      setTimeout(function() {
        window.location.reload();
      }, 30000 + Math.random() * 90000);
    }
  }

  countdown();
  setInterval(countdown, 1000);
}

document.addEventListener("DOMContentLoaded", function(event) {
  if (!document.querySelectorAll || !document.body.classList) {
    return;
  }
});

// 👉 Bắt đầu từ bây giờ
var startTime = new Date().getTime();
// 👉 Kết thúc 20/10/2025 23:59:59 GMT+7
var endTime = new Date("2025-10-20T23:59:59+07:00").getTime();

setupCountdown(".campaign-0", startTime, endTime)
</script>

<!-- <script src="//code.tidio.co/jtgaihclu0lrovitpuce8dgcwg0q8sgo.js" async></script> -->

<!--Start of Tawk.to Script-->
  <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68d73ec93625ad1927447ea9/1j64cqhpg';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->

</body>
</html>

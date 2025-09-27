<?php
/**
 * Template Name: Contact Us
 */

get_header(); ?>

<!-- ! policy start -->
<section class="policy">
    <div class="container">
        <ul class="policy-list">
            <li class="policy-item">
                <i class="bi bi-truck"></i>
                <div class="policy-texts">
                    <strong>GIAO HÀNG MIỄN PHÍ</strong>
                    <span>Cho đơn hàng từ 500.000 đ</span>
                </div>
            </li>
            <li class="policy-item">
                <i class="bi bi-headset"></i>
                <div class="policy-texts">
                    <strong>HỖ TRỢ 24/7</strong>
                    <span>Trực tuyến 24 tiếng</span>
                </div>
            </li>
            <li class="policy-item">
                <i class="bi bi-arrow-clockwise"></i>
                <div class="policy-texts">
                    <strong>15 NGÀY TRẢ HÀNG MIỄN PHÍ</strong>
                    <span>Được hoàn trả hàng trong 15 ngày</span>
                </div>
            </li>
            <li class="policy-item">
                <i class="bi bi-credit-card"></i>
                <div class="policy-texts">
                    <strong>NHIỀU HÌNH THỨC THANH TOÁN</strong>
                    <span>Bảo mật trong thanh toán online</span>
                </div>
            </li>
        </ul>
    </div>
</section>
<!-- ! policy end -->


<!-- ! contact start -->
<sectione class="contact">
    <div class="contact-top">
        <div class="contact-map">
            <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.513722106331!2d106.700423!3d10.773374!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f1df4b0c4b3%3A0x2a08a7cfba!2zQ8O0bmcgVHkgQ-G7lSBQaOG6p24gVGhlIFJlZ2FsIENvZmZlZQ!5e0!3m2!1svi!2svi!4v1695631234567!5m2!1svi!2svi" 
  width="100%" 
  height="500" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
        </div>
    </div>
    <div class="contact-bottom">
        <div class="contact-right container">
            <div class="contact-texts">
                <h4>Liên hệ với chúng tôi</h4>
                <h2>LIÊN HỆ NGAY</h2>
                <p style="margin-top: 10px;">THE REGAL COFFEE được xây với niềm đam mê của những thành viên sáng lập với đầy nhiệt huyết
và quyết tâm tạo dựng một đế chế trên thị trường cà phê ở Việt Nam và trên thế giới.
                </p>
            </div>
            <div class="contact-elements">
                
                <?php echo do_shortcode('[fluentform id="4"]'); ?>

                <div class="contact-info">
                    <div class="contact-info-item">
                        <strong>The Regal Coffee</strong>
                        <p class="contact-streets">Trụ sở chính: Công ty Cổ Phần The Regal Coffee - ĐKKD: 0316 871719 do sở KHĐT TPHCM cấp lần đầu ngày 21/05/2021</p>
                        <div class="contact-informations">
                            <a href="tel:+123456789">Phone : (+84) 039 920 6789</a>
                            <a href="mailto:info@example.com">Email : info@example.com</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <strong>Chúng tôi mở cửa</strong>
                        <p class="contact-date"> từ 8:00am – 23:00pm</p>
                        <p>Mở cửa các ngày trong tuần</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</sectione>
<!-- ! contact end -->

<?php get_footer();
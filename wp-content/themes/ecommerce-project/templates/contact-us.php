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


<!-- ! contact start -->
<sectione class="contact">
    <div class="contact-top">
        <div class="contact-map">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d195884.7199739243!2d32.76276475!3d39.903376550000004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d347d520732db1%3A0xbdc57b0c0842b8d!2sAnkara!5e0!3m2!1str!2str!4v1674751584282!5m2!1str!2str"
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
    <div class="contact-bottom">
        <div class="contact-right container">
            <div class="contact-texts">
                <h4>Contact With Us</h4>
                <h2>Get In Touch</h2>
                <p>In hac habitasse platea dictumst. Pellentesque viverra sem nec orci lacinia, in bibendum urna mollis. Quisque nunc lacus, varius vel leo a, pretium lobortis metus. Vivamus consectetur consequat justo.
                </p>
            </div>
            <div class="contact-elements">
                <form class="contact-form">
                    <div>
                        <label for="">Your Name
                            <span>*</span>
                        </label>
                        <input type="text" required>
                    </div>
                    <div>
                        <label for="">Your Email Address
                            <span>*</span>
                        </label>
                        <input type="email" required>
                    </div>
                    <div>
                        <label for="">Subject
                            <span>*</span>
                        </label>
                        <input type="text" required>
                    </div>
                    <div>
                        <label for="">Your Message
                            <span>*</span>
                        </label>
                        <textarea required></textarea>
                    </div>
                    <button class="btn btn-sm form-button   ">Send Message</button>
                </form>
                <div class="contact-info">
                    <div class="contact-info-item">
                        <strong>Clotya Store</strong>
                        <p class="contact-streets">Clotya Store Germany — 785 15h Street, Office 478/B Green Mall Berlin, De 81566</p>
                        <div class="contact-informations">
                            <a href="tel:+123456789">Phone : +1 234 67 89</a>
                            <a href="mailto:abc@gmail.com">Email : abc@gmail.com</a>
                        </div>
                    </div>
                    <div class="contact-info-item">
                        <strong>Opening Hours</strong>
                        <p class="contact-date">Monday - Friday : 9am - 5pm</p>
                        <p>Weekend Closed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</sectione>
<!-- ! contact end -->

<?php get_footer();
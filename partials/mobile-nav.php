<!--===== MOBILE HEADER STARTS =======-->
<div class="mobile-header <?= isset($headerClass) ? $headerClass : '' ?> mobile-haeder<?= isset($no) ? $no : '1' ?> d-block d-lg-none">
    <div class="container">
        <div class="col-12">
            <div class="mobile-header-elements">
                <div class="mobile-logo">
                    <a href="index.php">
                        <?php if (isset($no) && $no == 2): ?>
                            <img src="assets/img/logo/vl-logo-2.1.png" alt="">
                        <?php elseif (isset($no) && $no == 3): ?>
                            <img src="assets/img/logo/vl-logo-3.1.png" alt="">
                        <?php elseif (isset($no) && $no == 4): ?>
                            <img src="assets/img/logo/vl-footer-logo4.1.png" alt="">
                        <?php elseif (isset($no) && $no == 5): ?>
                            <img src="assets/img/logo/vl-logo-5.1.png" alt="">
                        <?php else: ?>
                            <img src="assets/img/logo/sersed_logo.png" alt="">
                        <?php endif; ?>
                    </a>
                </div>
                <div class="mobile-lang-switcher">
                    <a href="?lang=tr" title="Türkçe">
                        <img src="assets/img/flags/tr.png" alt="Türkçe" width="25">
                    </a>
                    <a href="?lang=en" title="English">
                        <img src="assets/img/flags/en.png" alt="English" width="25">
                    </a>
                    <a href="?lang=ar" title="العربية">
                        <img src="assets/img/flags/ar.png" alt="Arabic" width="25">
                    </a>
                    <a href="?lang=ru" title="Русский">
                        <img src="assets/img/flags/ru.png" alt="Russian" width="25">
                    </a>
                </div>
                <div class="mobile-nav-icon dots-menu <?= isset($iconClass) ? $iconClass : '' ?>">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mobile-sidebar mobile-sidebar1">
    <div class="logosicon-area">
        <div class="logos">
            <?php if (isset($no) && $no == 5): ?>
                <img src="assets/img/logo/vl-footer-logo-5.1.png" alt="">
            <?php elseif (isset($no) && $no == 4): ?>
                <img src="assets/img/logo/vl-footer-logo4.1.png" alt="">
            <?php else: ?>
                <img src="assets/img/logo/vl-footer-logo-1.1.png" alt="">
            <?php endif; ?>
        </div>
        <div class="menu-close">
            <i class="fa-solid fa-xmark"></i>
        </div>
    </div>
    <div class="mobile-nav mobile-nav1">
        <ul class="mobile-nav-list nav-list1">
            <li><a href="index.php"><?= t('nav_home'); ?></a></li>
            <li><a href="about.php"><?= t('nav_about'); ?></a></li>
            <li><a href="blog.php"><?= t('nav_blog'); ?></a></li>
            <li><a href="products/products.php"><?= t('nav_projects'); ?></a></li>
            <li><a href="contact.php"><?= t('nav_contact'); ?></a></li>
        </ul>

        <div class="allmobilesection">
            <a href="contact.php" class="header-mobile-btn1">
                <?= t('let_s_start'); ?> <span><i class="fa-solid fa-arrow-right"></i></span>
            </a>

            <div class="vl-mobile-contact1">
                <h3 class="title"><?= t('contact_info'); ?></h3>
                <div class="footer1-contact-info">
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-phone-volume"></i>
                        </div>
                        <div class="contact-info-text">
                            <a href="tel:+905306626407">+90 530 662 64 07</a>
                        </div>
                    </div>
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-info-text">
                            <a href="mailto:sersed@sersed.com">sersed@sersed.com</a>
                        </div>
                    </div>
                    <div class="contact-info-single">
                        <div class="contact-info-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="contact-info-text">
                            <span><?= t('address_detail'); ?></span>
                        </div>
                    </div>
                    <div class="vl-mobile-contact1">
                        <h3 class="title"><?= t('social_media'); ?></h3>
                        <div class="social-links-mobile-menu">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== MOBILE HEADER ENDS =======-->

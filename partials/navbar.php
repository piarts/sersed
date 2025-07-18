<?php if (!isset($headerTop)): ?>
    <!-- ===================== HEADER TOP AREA START =====================-->
    <div class="vl-header-top d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="vl-header-top-content">
                        <!--<p>Are you ready to free case evaluation today? </p>
                        <a href="#" class="top-contact">Contact Us</a>-->
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vl-header-top-icon d-flex align-items-center">
                        <div class="vl-header-top-icbox">
                            <div class="top-icon">
                                <span><img src="assets/img/icons/vl-top-ic-1.1.svg" alt=""></span>
                            </div>
                            <div class="top-content">
                                <a href="mailto:info@sersed.com"><?php echo t('sersed@sersed.com'); ?></a>
                            </div>
                        </div>

                        <div class="vl-header-top-icbox">
                            <div class="top-icon">
                                <span><img src="assets/img/icons/vl-top-ic-1.2.svg" alt=""></span>
                            </div>
                            <div class="top-content">
                                <a href="tel:0546 416 78 34"><?php echo t('0546 416 78 34'); ?></a>
                            </div>
                        </div>
                        <?php $activeLang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'tr'); ?>
                        <!-- Dil seçiciyi en sağa yerleştirmek için -->
                        <div class="language-switcher d-flex align-items-center gap-2 ms-auto">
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

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ===================== HEADER TOP AREA END =====================-->
<?php endif; ?>

<!--=====HEADER START=======-->
<header>
    <div class="header-area homepage1 header header-sticky d-none d-lg-block <?= isset($headerTop) ? '' : 'mt-16' ?> <?= isset($headerClass) ? $headerClass : '' ?>" id="header">
        <div class="container<?= isset($isFuild) ? '-fluid' : '' ?>">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-elements <?= isset($elementClass) ? $elementClass : '' ?> header-elements-<?= isset($no) ? $no : '1' ?>">
                        <div class="site-logo">
                            <a href="index.php">
                                <?php if (isset($demo2)): ?>
                                    <img src="assets/img/logo/vl-logo-2.1.png" alt="">
                                <?php elseif (isset($demo3)): ?>
                                    <img src="assets/img/logo/vl-logo-3.1.png" alt="">
                                <?php elseif (isset($demo4)): ?>
                                    <img src="assets/img/logo/vl-logo-4.1.png" alt="">
                                <?php elseif (isset($demo5)): ?>
                                    <img src="assets/img/logo/vl-logo-5.1.png" alt="">
                                <?php else: ?>
                                    <img src="assets/img/logo/sersed_logo.webp" alt="" style="margin-left: 50px;">
                                <?php endif; ?>
                            </a>
                        </div>
                        <div class="main-menu <?= isset($divClass) ? $divClass : '' ?>">
                            <ul>
                                <li><a href="/"><?php echo t('nav_home'); ?> <!--<i class="fa-solid fa-angle-down"></i>--></a></li>
                                <li><a href="/hakkimizda"><?php echo t('nav_about'); ?></a></li>
                                <li><a href="#"><?php echo t('nav_blog'); ?> <!--<i class="fa-solid fa-angle-down"></i>--></a>
                                   <!-- <ul class="dropdown-padding">
                                        <li><a href="blog.php"><?php /*echo t('nav_blog'); */?></a></li>
                                        <li><a href="blog-left.php"><?php /*echo t('nav_blog_left'); */?></a></li>
                                        <li><a href="blog-right.php"><?php /*echo t('nav_blog_right'); */?></a></li>
                                        <li><a href="blog-single.php"><?php /*echo t('nav_blog_single'); */?></a></li>
                                    </ul>-->
                                </li>
                                <li><a href="products/products.php"><?php echo t('nav_projects'); ?></a></li>
                                  <!--  <ul class="dropdown-padding">
                                        <li><a href="service.php"><?php /*echo t('nav_our_services'); */?></a></li>
                                        <li><a href="team.php"><?php /*echo t('nav_our_volunteers'); */?></a></li>
                                        <li><a href="faq.php"><?php /*echo t('nav_faq'); */?></a></li>
                                        <li><a href="contact.php"><?php /*echo t('nav_contact'); */?></a></li>
                                        <li><a href="404.php"><?php /*echo t('nav_404'); */?></a></li>
                                    </ul>-->
                                </li>
                                <li><a href="contact.php"><?php echo t('nav_contact'); ?><!--<i class="fa-solid fa-angle-down"></i>--></a></li>
                            </ul>
                        </div>

                        <div class="btn-area">
                            <a href="assets/img/Sersed-Katalog.pdf"
                               class="header-btn1"
                               target="_blank"
                               rel="noopener noreferrer">
                                <?php echo t('nav_e_catalog'); ?>
                                <span><i class="fa-solid fa-arrow-right"></i></span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!--=====HEADER END =======-->

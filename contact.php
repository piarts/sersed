<?php
require_once 'config/language.php';  // Dil yapılandırması, kendi yoluna göre ayarla

$title = t('contact_title'); // Sayfa başlığı örneği
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">
<head>
    <?php
    include('partials/title-meta.php');
    include('partials/head-css.php');
    ?>
</head>
<body class="homepage1-body">

<?php include('partials/preloader.php'); ?>
<?php include('partials/navbar.php'); ?>
<?php include('partials/mobile-nav.php'); ?>

<!--===== BREADCRUMB AREA STARTS =======-->
<section class="vl-breadcrumb" style="background-image: url(./assets/img/breadcrumb/vl-contact-bg.webp);">
    <div class="shape1"><img src="assets/img/breadcrumb/breadcrumb-shape-1.1.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.2.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.3.png" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="vl-breadcrumb-title">
                    <h2 class="heading"><?= t('contact_heading') ?></h2>
                    <div class="vl-breadcrumb-list">
                        <span><a href="index.php"><?= t('nav_home') ?></a></span>
                        <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                        <span><a class="active" href="#"><?= t('contact_heading') ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== BREADCRUMB AREA ENDS =======-->

<!--===== CONTACT AREA STARTS =======-->
<section class="vl-contact-section-inner sp2" style="background-image: url('./assets/img/about/about-bg.jpg');">
    <div class="container">
        <div class="row flex-lg-row flex-column-reverse">
            <div class="col-lg-6 mb-30">
                <div class="vl-maps">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3148.43015806847!2d28.312817300000003!3d37.8970071!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14b8b88d8bdd751d%3A0x937a36c8e7830f78!2sSersed%20R%C3%B6mork!5e0!3m2!1str!2str!4v1751551032771!5m2!1str!2str" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-lg-6 mb-30">
                <div class="vl-section-content ml-50">
                    <div class="section-title">
                        <h2 class="title"><?= t('contact_title_main') ?></h2>
                        <p class="para pb-32"><?= t('contact_description') ?></p>
                    </div>

                    <!-- form start -->
                    <div class="vl-form-inner">
                        <form action="send-contact.php" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="name" placeholder="<?= t('contact_name') ?>*" required>
                                </div>
                                <div class="col-lg-6">
                                    <input type="text" name="surname" placeholder="<?= t('contact_surname') ?>*" required>
                                </div>
                                <div class="col-lg-12">
                                    <input type="email" name="email" placeholder="<?= t('contact_email') ?>*" required>
                                </div>
                                <div class="col-lg-12">
                                    <textarea name="message" id="message" placeholder="<?= t('contact_message') ?>*" required></textarea>
                                </div>
                                <div class="col-lg-12">
                                    <div class="btn-area">
                                        <button type="submit" class="header-btn1"><?= t('send') ?> <span><i class="fa-solid fa-arrow-right"></i></span></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--===== CONTACT AREA ENDS =======-->

<!--===== Icon AREA STARTS =======-->
<section class="vl-icon-box-inner pb-70 mt-24">
    <div class="container">
        <div class="row">
            <!-- icon box -->
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="iconbox">
                    <div class="icon-box-flex">
                        <div class="icon">
                            <span><img src="assets/img/icons/vl-phone-icon1.1.svg" alt=""></span>
                        </div>
                        <div class="icon-content">
                            <p class="para"><?= t('phone') ?></p>
                            <h3 class="title"><?= t('call_us') ?></h3>
                        </div>
                    </div>
                    <div class="contact-number">
                        <a href="tel:+05464167834" class="para">+90 546 416 7834</a>
                    </div>
                </div>
            </div>
            <!-- icon box -->
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="iconbox active">
                    <div class="icon-box-flex">
                        <div class="icon">
                            <span><img src="assets/img/icons/vl-phone-icon1.2.svg" alt=""></span>
                        </div>
                        <div class="icon-content">
                            <p class="para"><?= t('mail') ?></p>
                            <h3 class="title"><?= t('send_mail') ?></h3>
                        </div>
                    </div>
                    <div class="contact-number">
                        <a href="mailto:sersed@sersed.com" class="para">sersed@sersed.com</a><br>
                    </div>
                </div>
            </div>

            <!-- icon box -->
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="iconbox">
                    <div class="icon-box-flex">
                        <div class="icon">
                            <span><img src="assets/img/icons/vl-phone-icon1.3.svg" alt=""></span>
                        </div>
                        <div class="icon-content">
                            <p class="para"><?= t('address') ?></p>
                            <h3 class="title"><?= t('our_location') ?></h3>
                        </div>
                    </div>
                    <div class="contact-number">
                        <a href="#" class="para"><?= t('address_detail') ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== Icon AREA ENDS =======-->

<!--===== CTA AREA STARTS =======-->
<section class="vl-cta">
    <div class="container">
        <div class="vl-cta-bg" style="background-image: url(./assets/img/cta/vl-cta-1.1.png);">
            <div class="vl-cta-shap dot-shap">
                <img src="assets/img/shape/vl-arow-shap-1.1.png" alt="">
            </div>
            <div class="vl-cta-shap shap-1"><img src="assets/img/shape/vl-cta-1.1.webp" alt=""></div>
            <div class="vl-cta-shap shap-2"><img src="assets/img/shape/vl-cta-1.2.png" alt=""></div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="vl-cta-content text-center">
                        <h2 class="title text-anime-style-3"><?= t('cta_title') ?></h2>
                        <p data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300"><?= t('cta_description') ?></p>
                        <div class="vl-cta-form text-center mx-auto" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
                            <form action="#">
                                <input type="email" placeholder="<?= t('enter_email') ?>">
                                <div class="btn-area vl-cta-btn1">
                                    <button class="header-btn1"><?= t('send') ?> <span><i class="fa-solid fa-arrow-right"></i></span></button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== CTA AREA ENDS =======-->

<?php include('partials/footer.php'); ?>
<?php include('partials/footer-scripts.php'); ?>

</body>
</html>

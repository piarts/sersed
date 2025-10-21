<?php
require_once 'config/language.php';  // Dil yapılandırması, kendi yoluna göre ayarla

$title = t('nav_about');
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
<section class="vl-breadcrumb" style="background-image: url(./assets/img/breadcrumb/vl-contact-bg.jpg);">
    <div class="shape1"><img src="assets/img/breadcrumb/breadcrumb-shape-1.1.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.2.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.3.png" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="vl-breadcrumb-title">
                    <h2 class="heading"><?php echo t('nav_about'); ?></h2>
                    <div class="vl-breadcrumb-list">
                        <span><a href="index.php"><?php echo t('nav_home'); ?></a></span>
                        <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                        <span><a class="active" href="#"><?php echo t('nav_about'); ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== BREADCRUMB AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<section class="vl-about5 sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="vl-about-content">
                    <div class="vl-section-title-1 mb-50">
                        <h5 class="subtitle"><?php echo t('about_page_subtitle'); ?></h5>
                        <h2 class="title"><?php echo t('about_page_main_title'); ?></h2>
                        <p><?php echo t('about_page_main_description'); ?></p>
                    </div>

                    <div class="row">
                        <div class="col-lg-12 col-md-6">
                            <!-- single thumbnail -->
                            <div class="vl-sm-thumb mb-30">
                                <img class="w-100" src="assets/img/about/vl-about-thum-inner-sm-1.1.avif" alt="">
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-6">
                            <!-- single thumbnail -->
                            <div class="vl-sm-thumb2 mb-30">
                                <img class="w-100" src="assets/img/about/vl-about-thum-inner-sm-1.2.avif" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="vl-about-content2 ml-20">
                    <!-- thumbnail -->
                    <div class="large-thumb mb-30">
                        <img class="w-100" src="assets/img/about/vl-about-thum-inner-large-1.3.avif" alt="">
                    </div>
                    <!-- content -->
                    <div class="content mb-30">
                        <p class="para"><?php echo t('about_page_secondary_description'); ?></p>

                        <!-- icon list -->
                        <div class="icon-list-box box2">
                            <ul>
                                <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('about_page_feature_1'); ?></li>
                                <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('about_page_feature_2'); ?></li>
                                <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('about_page_feature_3'); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== ABOUT AREA ENDS =======-->

<!--===== MISSION AREA STARTS =======-->
<section class="vl-about-mission-bg sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="mision-thumb mb-30">
                            <img class="w-100" src="assets/img/about/vl-about-mission-thumb.avif" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mission-content ml-20 mb-30">
                            <h2 class="title pb-20"><?php echo t('mission_title'); ?></h2>
                            <p class="para pb-16"><?php echo t('mission_description_1'); ?></p>
                            <p class="para"><?php echo t('mission_description_2'); ?></p>

                            <!-- icon list -->
                            <div class="icon-list-box pt-20">
                                <ul>
                                    <li><span><i class="fa-solid fa-check"></i></span><?php echo t('mission_point_1'); ?></li>
                                    <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('mission_point_2'); ?></li>
                                    <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('mission_point_3'); ?></li>
                                    <li><span><i class="fa-solid fa-check"></i></span> <?php echo t('mission_point_4'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== MISSION AREA ENDS =======-->

<!--===== VISION AREA STARTS =======-->
<section class="vl-about-vission-bg sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="vission-thumb mb-30">
                    <img class="w-100" src="assets/img/about/vl-vission2.avif" alt="">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="vl-vission-content ml-50 mb-30">
                    <div class="vl-section-title-1">
                        <h5 class="subtitle"><?php echo t('vision_section_subtitle'); ?></h5>
                        <h2 class="title"><?php echo t('vision_section_title'); ?></h2>
                        <p><?php echo t('vision_section_description'); ?></p>
                    </div>

                    <div class="vl-vission-tab2">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true"><?php echo t('mission_tab'); ?></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"><?php echo t('vision_tab'); ?></button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false"><?php echo t('history_tab'); ?></button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                                <p class="para"><?php echo t('mission_tab_content'); ?></p>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                                <p class="para"><?php echo t('vision_tab_content'); ?></p>
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                                <p class="para"><?php echo t('history_tab_content'); ?></p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!--===== VISION AREA ENDS =======-->

<!--===== COUNTER AREA STARTS =======-->
<section class="vl-counter5 counter-iner sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="vl-counter-content mb-30">
                    <div class="vl-section-title-1">
                        <h5 class="subtitle"><?php echo t('stats_subtitle'); ?></h5>
                        <h2 class="title"><?php echo t('stats_title'); ?></h2>
                        <p class="para pb-32"><?php echo t('stats_description'); ?></p>

                        <div class="btn-area">
                            <a href="contact.php" class="header-btn1"><?php echo t('contact_us_button'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-10">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <!-- single counter box -->
                        <div class="single-counter-box counter-box-2">
                            <h3 class="title"> <span class="title counter">150</span>+</h3>
                            <span class="pt-20"><?php echo t('stats_projects_completed'); ?></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <!-- single counter box -->
                        <div class="single-counter-box counter-box-2 active">
                            <h3 class="title"> <span class="title counter">5000</span>+ m²</h3>
                            <span class="pt-20"><?php echo t('stats_monthly_capacity'); ?></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <!-- single counter box -->
                        <div class="single-counter-box counter-box-2">
                            <h3 class="title"> <span class="title counter">100</span>%</h3>
                            <span class="pt-20"><?php echo t('stats_natural_stones'); ?></span>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <!-- single counter box -->
                        <div class="single-counter-box counter-box-2">
                            <h3 class="title"> <span class="title counter">3.000</span>+</h3>
                            <span class="pt-20"><?php echo t('stats_partners_customers'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== COUNTER AREA ENDS =======-->

<!--===== CTA AREA STARTS =======-->
<section class="vl-cta" style="margin-top: 20px">
    <div class="container">
        <div class="vl-cta-bg" style="background-image: url(./assets/img/cta/vl-cta-1.1.png);">
            <div class="row">
                <div class="col-lg-12">
                    <div class="vl-cta-content text-center">
                        <h2 class="title text-anime-style-3"><?php echo t('cta_title'); ?></h2>
                        <p data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300"><?php echo t('cta_description'); ?></p>
                        <div class="vl-cta-form text-center mx-auto" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="300">
                            <form action="#">
                                <input type="email" placeholder="<?php echo t('enter_email'); ?>">
                                <div class="btn-area vl-cta-btn1">
                                    <button class="header-btn1"><?php echo t('send'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></button>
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
<?php
// Include language configuration at the top
require_once 'config/language.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">
<head>
    <?php
    $title = t('company_name');
    include('partials/title-meta.php');
    ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body class="homepage1-body">

<?php include('partials/preloader.php'); ?>
<?php include('partials/navbar.php'); ?>
<?php include('partials/mobile-nav.php'); ?>

<!--===== HERO AREA STARTS =======-->
<div class="vl-banner p-relative fix">
    <div class="slider-active-1">
        <!-- single slider -->
        <div class="vl-hero-slider vl-hero-bg" style="background-image: url(./assets/img/banner/vl-banner-1.1.webp);">
            <div class="vl-hero-shape shape-1">
                <img src="assets/img/shape/vl-hero-shape-1.1.png" alt="">
            </div>
            <div class="vl-hero-shape shape-2">
                <!--<img src="assets/img/shape/vl-hero-shape-1.2.png" alt="">-->
            </div>

            <div class="vl-hero-social d-none d-lg-block">
                <h4 class="title"><?php echo t('follow_us'); ?></h4>
                <div class="vl-hero-social-icon">
                    <ul>
                        <li><a href="https://www.facebook.com/sersedromork/?locale=tr_TR"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="https://www.instagram.com/sersedss/"><i class="fa-brands fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="vl-hero-section-title">
                            <h1 class="vl-title text-anime-style-3"><?php echo t('hero_title_1'); ?></h1>
                            <p><?php echo t('hero_subtitle_1'); ?></p>
                            <div class="vl-hero-btn">
                                <a href="contact.php" class="header-btn1"><?php echo t('learn_more'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5"></div>
                </div>
            </div>
        </div>
        <!-- single slider -->
        <div class="vl-hero-slider vl-hero-bg" style="background-image: url(./assets/img/banner/vl-banner-1.2.webp);">
            <div class="vl-hero-shape shape-1">
                <img src="assets/img/shape/vl-hero-shape-1.1.png" alt="">
            </div>
            <div class="vl-hero-shape shape-2">
                <!-- <img src="assets/img/shape/vl-hero-shape-1.2.png" alt="">-->
            </div>

            <div class="vl-hero-social d-none d-lg-block">
                <h4 class="title"><?php echo t('follow_us'); ?></h4>
                <div class="vl-hero-social-icon">
                    <ul>
                        <li><a href="https://www.facebook.com/sersedromork/?locale=tr_TR"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="https://www.instagram.com/sersedss/"><i class="fa-brands fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>

            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <div class="vl-hero-section-title">
                            <h1 class="vl-title text-anime-style-3"><?php echo t('hero_title_2'); ?></h1>
                            <p><?php echo t('hero_subtitle_2'); ?></p>
                            <div class="vl-hero-btn">
                                <a href="contact.php" class="header-btn1"><?php echo t('learn_more'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="vl-arrow">
        <span class="prev-arow"><i class="fa-solid fa-angle-right"></i></span>
        <span class="next-arow"><i class="fa-solid fa-angle-left"></i></span>
    </div>
</div>
<!--===== HERO AREA ENDS =======-->

<!--===== ABOUT AREA STARTS =======-->
<section class="vl-about-section sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="vl-about-content">
                    <div class="vl-section-title-1">
                        <h5 class="subtitle" data-aos="fade-right" data-aos-duration="800" data-aos-delay="300"><?php echo t('about'); ?></h5>
                        <h2 class="title text-anime-style-3"><?php echo t('about_title'); ?></h2>
                        <p class="pb-32" data-aos="fade-right" data-aos-duration="800" data-aos-delay="300"><?php echo t('about_description'); ?></p>
                    </div>
                    <div class="vl-about-grid">
                        <!-- single icon box -->
                        <div class="vl-about-icon-box mb-30">
                            <div class="vl-about-icon">
                                <span><img src="assets/img/icons/vl-about-1.1.svg" alt=""></span>
                            </div>
                            <div class="vl-icon-content">
                                <h3 class="title"><a href="service.php"><?php echo t('about_box_1_title'); ?></a></h3>
                                <p><?php echo t('about_box_1_text'); ?></p>
                            </div>
                        </div>
                        <!-- single icon box -->
                        <div class="vl-about-icon-box mb-30">
                            <div class="vl-about-icon">
                                <span><img src="assets/img/icons/vl-about-1.2.svg" alt=""></span>
                            </div>
                            <div class="vl-icon-content">
                                <h3 class="title"><a href="service.php"><?php echo t('about_box_2_title'); ?></a></h3>
                                <p><?php echo t('about_box_2_text'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-30">
                <div class="vl-about-large-thumb reveal">
                    <img class="w-100" src="assets/img/about/vl-about-1.1.webp" alt="">
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-30">
                <div class="vl-about-sm-content" data-aos="zoom-in-up" data-aos-duration="1000" data-aos-delay="300">
                    <p><?php echo t('about_small_text'); ?></p>
                    <div class="btn-area">
                        <a href="team.php" class="header-btn1"><?php echo t('our_video'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                    </div>
                    <div class="vl-about-sm-thumb d-none d-md-block">
                        <img class="w-100" src="assets/img/about/vl-about-1.2.webp" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== ABOUT AREA ENDS =======-->



<!--===== Gallery AREA STARTS =======-->
<section class="vl-gallery sp2">
    <div class="container">
        <div class="vl-gallery-content mb-10">
            <div class="vl-section-title-1">
                <h5 class="subtitle" data-aos="fade-right" data-aos-duration="800" data-aos-delay="300"><?php echo t('gallery'); ?></h5>
                <h2 class="title text-anime-style-3"><?php echo t('gallery_title'); ?></h2>
                <p data-aos="fade-right" data-aos-duration="800" data-aos-delay="300"><?php echo t('gallery_description'); ?></p>
            </div>
            <div class="vl-gallery-btn text-end" data-aos="fade-left" data-aos-duration="900" data-aos-delay="300">
                <div class="btn-area">
                    <a href="event-single.php" class="header-btn1"><?php echo t('view_gallery'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach(t('gallery_items') as $index => $item): ?>
                <div class="col-lg-3 col-md-6 mb-30" style="max-width: 100%; width: 430px;" data-aos="zoom-in-up" data-aos-duration="<?php echo 800 + ($index * 100); ?>" data-aos-delay="200">
                    <div class="vl-single-box">
                        <a href="<?php echo $item['image']; ?>" data-lightbox="image-1">
                            <img class="w-100" src="<?php echo $item['image']; ?>" alt="Gallery Image <?php echo $index + 1; ?>">
                        </a>
                        <a href="<?php echo $item['image']; ?>" data-lightbox="image-1" class="search-ic">
                            <span><img src="assets/img/icons/vl-gallery-search-1.1.svg" alt="Search Icon"></span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!--===== TESTIMONIAL AREA STARTS =======-->
<section class="vl-testimonial vl-testimonial-bg sp1">
    <div class="container">
        <div class="vl-section-title-1 white mb-60 text-center">
            <h5 class="subtitle" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"><?php echo t('testimonials'); ?></h5>
            <h2 class="title text-anime-style-3"><?php echo t('testimonials_title'); ?></h2>
            <p data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"><?php echo t('testimonials_description'); ?></p>
        </div>

        <div class="row">
            <div class="vl-testimonial-arow p-relative">
                <div id="testimoni1" class="owl-carousel owl-theme">
                    <?php foreach (t('testimonials_data') as $testimonial): ?>
                        <div class="vl-testimonial-box-content">
                            <p><?php echo $testimonial['text']; ?></p>

                            <div class="vl-testimonial-box-auth">
                                <div class="vl-auth-desc">
                                    <div class="auth-img">
                                        <img src="<?php echo $testimonial['image']; ?>" alt="<?php echo $testimonial['name']; ?>">
                                    </div>
                                    <div class="auth-title">
                                        <h4 class="title"><a href="#"><?php echo $testimonial['name']; ?></a></h4>
                                        <span><?php echo $testimonial['city']; ?></span>
                                    </div>
                                </div>
                                <div class="vl-auth-quote">
                                    <span><img src="assets/img/icons/vl-qut-1.1.svg" alt=""></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== TESTIMONIAL AREA ENDS =======-->
<!--===== Blog AREA STARTS =======-->
<section class="vl-blg sp2">
    <div class="container">
        <div class="vl-section-title-1 mb-10 text-center">
            <h5 class="subtitle" data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"><?php echo t('blogs'); ?></h5>
            <h2 class="title text-anime-style-3"><?php echo t('blog_title'); ?></h2>
            <p data-aos="fade-up" data-aos-duration="800" data-aos-delay="300"><?php echo t('blog_description'); ?></p>
        </div>
        <div class="row">
            <?php
            // Blog anahtarlarını listeleyelim
            $blogKeys = ['blog_1', 'blog_2', 'blog_3'];
            foreach ($blogKeys as $index => $key):
                $blog = t($key);
                $aosAnimation = $index === 0 ? 'fade-right' : ($index === 1 ? 'fade-up' : 'fade-left');
                $aosDuration = 1200 - ($index * 200);
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="vl-single-blg-item mb-30" data-aos="<?= $aosAnimation ?>" data-aos-duration="<?= $aosDuration ?>" data-aos-delay="300">
                        <div class="vl-blg-thumb">
                            <a href="<?= $blog['link'] ?>"><img class="w-100" src="assets/img/blog/<?= $blog['image'] ?>" alt=""></a>
                        </div>
                        <div class="vl-meta">
                            <ul>
                                <li><a href="#"><span class="top-minus"><img src="assets/img/icons/vl-calender-1.1.svg" alt=""></span> <?= $blog['date'] ?></a></li>
                                <li><a href="#"><span class="top-minus"><img src="assets/img/icons/vl-user-1.1.svg" alt=""></span> <?= $blog['author'] ?></a></li>
                            </ul>
                        </div>
                        <div class="vl-blg-content">
                            <h3 class="title"><a href="<?= $blog['link'] ?>"><?= $blog['title'] ?></a></h3>
                            <p><?= $blog['summary'] ?></p>
                            <a href="<?= $blog['link'] ?>" class="read-more"><?= t('read_more') ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--===== CTA AREA STARTS =======-->
<section class="vl-cta">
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
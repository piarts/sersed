<?php
require_once 'config/language.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">
<head>
    <?php
    $title = t('company_name');
    include('partials/title-meta.php');
    include('partials/head-css.php');
    ?>
</head>

<body class="homepage1-body">

<?php include('partials/navbar.php'); ?>
<?php include('partials/mobile-nav.php'); ?>

<!-- HERO -->
<div class="vl-banner p-relative fix">
    <div class="slider-active-1">

        <!-- Slide 1 -->
        <div class="vl-hero-slider vl-hero-bg" style="background-image: url(assets/img/banner/vl-banner-1.1.webp);">
            <div class="vl-hero-shape shape-1">
                <img src="assets/img/shape/vl-hero-shape-1.1.png" alt="">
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
                                <a href="about.php" class="header-btn1"><?php echo t('learn_more'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="vl-hero-slider vl-hero-bg" style="background-image: url(assets/img/banner/vl-banner-1.2.webp);">
            <div class="vl-hero-shape shape-1">
                <img src="assets/img/shape/vl-hero-shape-1.1.png" alt="">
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
                                <a href="about.php" class="header-btn1"><?php echo t('learn_more'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="vl-arrow">
        <span class="prev-arow"><i class="fa-solid fa-angle-right"></i></span>
        <span class="next-arow"><i class="fa-solid fa-angle-left"></i></span>
    </div>
</div>

<!-- ABOUT -->
<section class="vl-about-section sp2">
    <div class="vl-about-hero-content position-relative">
        <div class="vl-about-plant-image" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
            <img src="assets/img/about/vl-about-1.1.1.webp" alt="Fidan Büyümesi" class="img-fluid">
        </div>
        <div class="vl-about-overlay-content" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
            <div class="overlay-inner">
                <h5 class="overlay-subtitle"><?php echo t('about'); ?></h5>
                <h2 class="overlay-title"><?php echo t('about_page_main_title'); ?></h2>
                <p class="overlay-description"><?php echo t('about_page_main_description'); ?></p>

                <div class="overlay-buttons">
                    <a href="about.php" class="about-btn primary-btn">
                        <?php echo t('learn_more'); ?>
                        <span><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GALLERY -->
<section class="vl-gallery sp2">
    <div class="container">
        <div class="vl-gallery-content mb-10">
            <div class="vl-section-title-1">
                <h5 class="subtitle"><?php echo t('gallery'); ?></h5>
                <h2 class="title text-anime-style-3"><?php echo t('gallery_title'); ?></h2>
                <p><?php echo t('gallery_description'); ?></p>
            </div>
            <div class="vl-gallery-btn text-end">
                <a href="gallery.php" class="header-btn1"><?php echo t('view_gallery'); ?> <span><i class="fa-solid fa-arrow-right"></i></span></a>
            </div>
        </div>

        <div class="row">
            <?php foreach (t('gallery_items') as $item): ?>
                <div class="col-lg-3 col-md-6 mb-30">
                    <div class="vl-single-box">
                        <a href="<?php echo $item['image']; ?>" data-lightbox="image-1">
                            <img class="w-100" src="<?php echo $item['image']; ?>" alt="">
                        </a>
                        <a href="<?php echo $item['image']; ?>" data-lightbox="image-1" class="search-ic">
                            <span><img src="assets/img/icons/vl-gallery-search-1.1.svg" alt=""></span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="vl-testimonial vl-testimonial-bg sp1">
    <div class="container">
        <div class="vl-section-title-1 white mb-60 text-center">
            <h5 class="subtitle"><?php echo t('testimonials'); ?></h5>
            <h2 class="title text-anime-style-3"><?php echo t('testimonials_title'); ?></h2>
            <p><?php echo t('testimonials_description'); ?></p>
        </div>
        <div class="row">
            <div class="vl-testimonial-arow p-relative">
                <div id="testimoni1" class="owl-carousel owl-theme">
                    <?php foreach (t('testimonials_data') as $testimonial): ?>
                        <div class="vl-testimonial-box-content">
                            <p><?php echo $testimonial['text']; ?></p>
                            <div class="vl-testimonial-box-auth">
                                <div class="vl-auth-desc">
                                    <div class="auth-img"><img src="<?php echo $testimonial['image']; ?>" alt=""></div>
                                    <div class="auth-title">
                                        <h4 class="title"><?php echo $testimonial['name']; ?></h4>
                                        <span><?php echo $testimonial['city']; ?></span>
                                    </div>
                                </div>
                                <div class="vl-auth-quote"><span><img src="assets/img/icons/vl-qut-1.1.svg" alt=""></span></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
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

<?php include('partials/footer.php'); ?>
<?php include('partials/footer-scripts.php'); ?>

</body>
</html>

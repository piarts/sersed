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
                    <h2 class="heading"><?php echo t('nav_blog'); ?></h2>
                    <div class="vl-breadcrumb-list">
                        <span><a href="index.php"><?php echo t('nav_home'); ?></a></span>
                        <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                        <span><a class="active" href="#"><?php echo t('nav_blog'); ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== BREADCRUMB AREA ENDS =======-->
<!-- BLOG GRID -->
<section class="vl-blog-section py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            $blogs = t('blog_items');
            foreach ($blogs as $index => $blog):
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card" data-aos="fade-up" data-aos-duration="<?php echo 900 + $index * 100; ?>">
                        <img src="assets/img/blog/<?php echo $blog['image']; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                        <div class="blog-card-body">
                            <div class="blog-meta">
                                <span><i class="fa-regular fa-calendar"></i> <?php echo $blog['date']; ?></span>
                                <span><i class="fa-regular fa-user"></i> <?php echo $blog['author']; ?></span>
                            </div>
                            <h3><?php echo $blog['title']; ?></h3>
                            <p><?php echo $blog['summary']; ?></p>
                            <a href="" class="read-more">
                                <?php echo t('read_more_arrow'); ?> →
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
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

<?php
require_once '../config/language.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">
<head>
    <base href="/sersed/">
    <?php
    $title = t('products_page_title');
    include('../partials/title-meta.php');
    include('../partials/head-css.php');
    ?>
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body class="homepage1-body">
<?php
include('../partials/preloader.php');
include('../partials/navbar.php');
include('../partials/mobile-nav.php');
?>

<section class="vl-breadcrumb" style="background-image: url(assets/img/breadcrumb/vl-contact-bg.webp);">
    <div class="shape1"><img src="assets/img/breadcrumb/breadcrumb-shape-1.1.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.2.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.3.png" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="vl-breadcrumb-title">
                    <h2 class="heading"><?php echo t('products_title'); ?></h2>
                    <div class="vl-breadcrumb-list">
                        <span><a href="index.php"><?php echo t('nav_home'); ?></a></span>
                        <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                        <span><a class="active" href="#"><?php echo t('products'); ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="products-wrapper"
     style="background:
        linear-gradient(to bottom, rgba(255,255,255,0.4) 80%, #fff),
        url('assets/img/products/bg-products.jpg') no-repeat center center / cover;
        padding-bottom: 60px;">

    <section class="vl-products sp2">
        <div class="container">
            <div class="row">
                <?php
                $products = t('products_list');
                foreach ($products as $index => $product): ?>
                    <div class="col-lg-4 col-md-6 mb-30"
                         data-aos="zoom-in-up"
                         data-aos-duration="<?php echo 800 + ($index * 100); ?>"
                         data-aos-delay="200">
                        <div class="vl-product-item">
                            <div class="vl-product-thumb">
                                <a href="products/product-detail.php?id=<?php echo $product['id']; ?>">
                                    <img class="w-100" src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                </a>
                            </div>
                            <div class="vl-product-content">
                                <h3 class="title">
                                    <a href="products/product-detail.php?id=<?php echo $product['id']; ?>">
                                        <?php echo $product['name']; ?>
                                    </a>
                                </h3>
                                <a href="products/product-detail.php?id=<?php echo $product['id']; ?>" class="details-btn">
                                    <?php echo t('view_details') ?: 'Detaylar'; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

</div>

<section class="vl-cta">
    <div class="container">
        <div class="vl-cta-bg" style="background-image: url(assets/img/cta/vl-cta-1.1.png);">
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

<?php
include('../partials/footer.php');
include('../partials/footer-scripts.php');
?>
</body>
</html>
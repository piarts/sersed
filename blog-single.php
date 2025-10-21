<?php
// Çok dillilik
require_once 'config/language.php';
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">

<head>
    <?php
    // Sekme başlığı
    $title = t('blogs_page_title') ?: t('blogs') ?: 'Blog';
    include('partials/title-meta.php');
    ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body class="homepage1-body">

<?php include('partials/preloader.php'); ?>
<?php include('partials/navbar.php'); ?>
<?php include('partials/mobile-nav.php'); ?>

<!--===== BREADCRUMB AREA STARTS =======-->
<section class="vl-breadcrumb" style="background-image: url(./assets/img/breadcrumb/vl-blog-bg.png);">
    <div class="shape1"><img src="assets/img/breadcrumb/breadcrumb-shape-1.1.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.2.png" alt=""></div>
    <div class="shape2"><img src="assets/img/breadcrumb/breadcrumb-shape-1.3.png" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="vl-breadcrumb-title">
                    <h2 class="heading"><?php echo t('our_blog_heading') ?: t('blogs') ?: 'Blog'; ?></h2>
                    <div class="vl-breadcrumb-list">
                        <span><a href="index.php"><?php echo t('home') ?: 'Home'; ?></a></span>
                        <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                        <span><a class="active" href="#"><?php echo t('our_blog_heading') ?: t('blogs') ?: 'Blog'; ?></a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--===== BREADCRUMB AREA ENDS =======-->

<!--===== BLOG AREA STARTS =======-->
<section class="vl-blog-inner sp2">
    <div class="container">
        <div class="row">
            <?php
            $items = t('blog_items');
            if (is_array($items) && !empty($items)):
                foreach ($items as $idx => $blog):
                    // id yoksa sıra numarasından üret
                    $id = isset($blog['id']) ? (int)$blog['id'] : ($idx + 1);
                    $img = htmlspecialchars($blog['image'] ?? '');
                    $date = htmlspecialchars($blog['date'] ?? '');
                    $author = htmlspecialchars($blog['author'] ?? '');
                    $titleTxt = htmlspecialchars($blog['title'] ?? '');
                    $summary = htmlspecialchars($blog['summary'] ?? '');
                    ?>
                    <!-- single blog box -->
                    <div class="col-lg-4 col-md-6">
                        <div class="vl-single-blg-item mb-30">
                            <div class="vl-blg-thumb">
                                <a href="blog-single.php?id=<?php echo $id; ?>">
                                    <img class="w-100" src="assets/img/blog/<?php echo $img; ?>" alt="">
                                </a>
                            </div>

                            <div class="vl-meta">
                                <ul>
                                    <li>
                                        <a href="#">
                    <span class="top-minus">
                      <img src="assets/img/icons/vl-calender-1.1.svg" alt="">
                    </span> <?php echo $date; ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                    <span class="top-minus">
                      <img src="assets/img/icons/vl-user-1.1.svg" alt="">
                    </span> <?php echo $author; ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="vl-blg-content">
                                <h3 class="title">
                                    <a href="blog-single.php?id=<?php echo $id; ?>"><?php echo $titleTxt; ?></a>
                                </h3>
                                <p><?php echo $summary; ?></p>
                                <a href="blog-single.php?id=<?php echo $id; ?>" class="read-more">
                                    <?php echo t('read_more') ?: 'Read More'; ?> <span><i class="fa-solid fa-arrow-right"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                endforeach;
            else:
                ?>
                <div class="col-12">
                    <p class="text-center"><?php echo t('no_blog_items') ?: 'Şu an gösterilecek blog bulunmuyor.'; ?></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- pagination (statik veya dil dosyasından kontrol edebilirsin) -->
        <?php if (t('blog_pagination_enabled')): ?>
            <div class="row">
                <div class="col-12 m-auto">
                    <div class="theme-pagination thme-pagination-mt text-center mt-18">
                        <ul>
                            <li><a href="<?php echo t('blog_prev_link') ?: '#'; ?>"><i class="fa-solid fa-angle-left"></i></a></li>
                            <?php
                            $pages = (int)(t('blog_total_pages') ?: 1);
                            $current = (int)(t('blog_current_page') ?: 1);
                            for ($p=1; $p<=$pages; $p++):
                                ?>
                                <li>
                                    <a class="<?php echo $p === $current ? 'active' : ''; ?>" href="<?php echo (t('blog_page_link_base') ?: '#') . $p; ?>">
                                        <?php echo str_pad((string)$p, 2, '0', STR_PAD_LEFT); ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li><a href="<?php echo t('blog_next_link') ?: '#'; ?>"><i class="fa-solid fa-angle-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<!--===== BLOG AREA ENDS =======-->

<!--===== CTA AREA STARTS =======-->
<section class="vl-cta">
    <div class="container">
        <div class="vl-cta-bg" style="background-image: url(./assets/img/cta/vl-cta-1.1.png);">
            <div class="vl-cta-shap dot-shap">
                <img src="assets/img/shape/vl-arow-shap-1.1.png" alt="">
            </div>
            <div class="vl-cta-shap shap-1"><img src="assets/img/shape/vl-cta-1.1.png" alt=""></div>
            <div class="vl-cta-shap shap-2"><img src="assets/img/shape/vl-cta-1.2.png" alt=""></div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="vl-cta-content text-center">
                        <h2 class="title"><?php echo t('cta_title') ?: 'CTA Title'; ?></h2>
                        <p><?php echo t('cta_description') ?: ''; ?></p>

                        <div class="vl-cta-form text-center mx-auto">
                            <form action="#">
                                <input type="email" placeholder="<?php echo t('enter_email') ?: 'Enter Your Email..'; ?>">
                                <div class="btn-area vl-cta-btn1">
                                    <button class="header-btn1">
                                        <?php echo t('subscribe') ?: t('send') ?: 'Subscribe'; ?>
                                        <span><i class="fa-solid fa-arrow-right"></i></span>
                                    </button>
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

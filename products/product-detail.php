<?php
require_once '../config/language.php';

$productId = isset($_GET['id']) ? intval($_GET['id']) : 1;
$products = t('products_list');
$currentProduct = null;

foreach ($products as $product) {
    if ($product['id'] == $productId) {
        $currentProduct = $product;
        break;
    }
}

if (!$currentProduct) {
    header('Location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $GLOBALS['lang']->getCurrentLanguage(); ?>">
<head>
    <base href="/sersed/">
    <?php
    $title = $currentProduct['name'] . ' - ' . t('company_name');
    include('../partials/title-meta.php');
    include('../partials/head-css.php');
    ?>
    <link rel="stylesheet" href="assets/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <style>
        .vl-product-info {
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
        }

        .vl-product-colors {
            margin-bottom: 30px;
        }

        .color-options-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .color-palette {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .color-option {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
        }

        .color-option:hover {
            transform: scale(1.1);
            border-color: #007bff;
        }

        .color-option.active {
            border-color: #007bff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2);
        }

        .color-option.blue {
            background-color: #007bff;
        }

        .color-option.red {
            background-color: #dc3545;
        }

        .color-option.green {
            background-color: #28a745;
        }

        .color-option.black {
            background-color: #343a40;
        }

        .color-option::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 16px;
            height: 16px;
            background: white;
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .color-option.active::after {
            opacity: 1;
        }

        .color-name {
            font-size: 14px;
            color: #666;
            margin-top: 8px;
            text-align: center;
        }
    </style>
</head>
<body class="homepage1-body">

<?php include('../partials/preloader.php'); ?>
<?php include('../partials/navbar.php'); ?>
<?php include('../partials/mobile-nav.php'); ?>

<section class="vl-breadcrumb" style="background-image: url(assets/img/breadcrumb/vl-contact-bg.webp);">
    <div class="container">
        <div class="vl-breadcrumb-title">
            <h2 class="heading"><?php echo t('product_detail'); ?></h2>
            <div class="vl-breadcrumb-list">
                <span><a href="index.php"><?php echo t('nav_home'); ?></a></span>
                <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                <span><a href="products/products.php"><?php echo t('products'); ?></a></span>
                <span class="dvir"><i class="fa-solid fa-angle-right"></i></span>
                <span><a class="active" href="#"><?php echo $currentProduct['name']; ?></a></span>
            </div>
        </div>
    </div>
</section>

<section class="vl-product-detail sp2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="vl-product-images">
                    <div class="vl-main-product-image mb-30" data-aos="fade-right">
                        <img id="mainProductImage" class="w-100" src="<?php echo $currentProduct['image']; ?>" alt="<?php echo $currentProduct['name']; ?>">
                    </div>
                    <?php if (!empty($currentProduct['gallery'])): ?>
                        <div class="vl-product-gallery">
                            <div class="vl-gallery-slider">
                                <div class="vl-gallery-item active" data-aos="fade-up" onclick="changeMainImage('<?php echo $currentProduct['image']; ?>')">
                                    <img class="w-100" src="<?php echo $currentProduct['image']; ?>" alt="<?php echo $currentProduct['name']; ?>">
                                </div>
                                <?php foreach ($currentProduct['gallery'] as $index => $galleryImage): ?>
                                    <div class="vl-gallery-item" data-aos="fade-up" data-aos-delay="<?php echo 100 * ($index + 1); ?>"
                                         onclick="changeMainImage('<?php echo $galleryImage; ?>')">
                                        <img class="w-100" src="<?php echo $galleryImage; ?>" alt="<?php echo $currentProduct['name'] . ' ' . ($index + 2); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="vl-product-info">
                   <!-- <h2 class="product-title"><?php /*echo $currentProduct['name']; */?></h2>-->
                    <div class="vl-product-specs mb-30">
                        <h4 class="specs-title"><?php echo t('technical_specs'); ?></h4>
                        <div class="specs-table-scroll">
                            <div class="specs-table">
                                <?php foreach ($currentProduct['specifications'] as $spec => $value): ?>
                                    <div class="spec-row">
                                        <span class="spec-label"><?php echo $spec; ?>:</span>
                                        <span class="spec-value"><?php echo $value; ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Renk Seçenekleri -->
                    <div class="vl-product-colors" data-aos="fade-up">
                        <h4 class="color-options-title"><?php echo t('color_options') ?: 'Renk Seçenekleri'; ?></h4>
                        <div class="color-palette">
                            <div class="color-option-wrapper">
                                <div class="color-option blue" data-color="blue" onclick="selectColor(this)"></div>
                                <div class="color-name"><?php echo t('blue') ?: 'Mavi'; ?></div>
                            </div>
                            <div class="color-option-wrapper">
                                <div class="color-option red" data-color="red" onclick="selectColor(this)"></div>
                                <div class="color-name"><?php echo t('red') ?: 'Kırmızı'; ?></div>
                            </div>
                            <div class="color-option-wrapper">
                                <div class="color-option green" data-color="green" onclick="selectColor(this)"></div>
                                <div class="color-name"><?php echo t('green') ?: 'Yeşil'; ?></div>
                            </div>
                            <div class="color-option-wrapper">
                                <div class="color-option black" data-color="black" onclick="selectColor(this)"></div>
                                <div class="color-name"><?php echo t('black') ?: 'Siyah'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ürün Açıklaması -->
            <?php if (!empty($currentProduct['description'])): ?>
                <div class="vl-product-description container" data-aos="fade-up">
                    <h3 class="description-title"><?php echo t('product_description'); ?></h3>
                    <div class="description-content">
                        <?php echo $currentProduct['description']; ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="vl-product-actions">
                <a href="contact.php" class="header-btn1">
                    <?php echo t('contact_for_price') ?: 'Fiyat için iletişime geçin'; ?>
                    <span><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
        <!-- Benzer Ürünler -->
        <div class="row mt-80">
            <div class="col-lg-12">
                <div class="vl-related-products">
                    <h3 class="related-title text-center mb-60 fs-1 fw-bold "><?php echo t('related_products') ?: 'Benzer Ürünler'; ?></h3>
                    <div class="row">
                        <?php
                        $relatedProducts = array_slice(array_filter($products, function($p) use ($currentProduct) {
                            return $p['id'] != $currentProduct['id'];
                        }), 0, 3);
                        foreach ($relatedProducts as $index => $product): ?>
                            <div class="col-lg-4 col-md-6 mb-30" data-aos="fade-up" data-aos-delay="<?php echo 100 * ($index + 1); ?>">
                                <div class="vl-product-item">
                                    <div class="vl-product-thumb">
                                        <a href="products/product-detail.php?id=<?php echo $product['id']; ?>">
                                            <img class="w-100" src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                        </a>
                                    </div>
                                    <div class="vl-product-content">
                                        <h3 class="title">
                                            <a href="products/product-detail.php?id=<?php echo $product['id']; ?>"><?php echo $product['name']; ?></a>
                                        </h3>
                                        <div class="vl-product-btn-area">
                                            <a href="products/product-detail.php?id=<?php echo $product['id']; ?>" class="header-btn1">
                                                <?php echo t('view_details') ?: 'Detayları Gör'; ?>
                                                <span><i class="fa-solid fa-arrow-right"></i></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-4">
                        <a href="products/products.php" class="header-btn1">
                            <?php echo t('view_more') ?: 'Tüm Ürünleri Gör'; ?>
                            <span><i class="fa-solid fa-arrow-right"></i></span>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?php include('../partials/footer.php'); ?>
<?php include('../partials/footer-scripts.php'); ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        duration: 2000,
        once: false
    });

    function changeMainImage(imageSrc) {
        document.getElementById('mainProductImage').src = imageSrc;
        document.querySelectorAll('.vl-gallery-item').forEach(item => {
            item.classList.remove('active');
            if (item.querySelector('img').src.includes(imageSrc.split('/').pop())) {
                item.classList.add('active');
            }
        });
    }

    function selectColor(colorElement) {
        // Tüm renk seçeneklerinden active sınıfını kaldır
        document.querySelectorAll('.color-option').forEach(option => {
            option.classList.remove('active');
        });

        // Seçilen renk seçeneğine active sınıfını ekle
        colorElement.classList.add('active');

        // Seçilen rengi konsola yazdır (isteğe bağlı)
        const selectedColor = colorElement.getAttribute('data-color');
        console.log('Seçilen renk:', selectedColor);
    }
</script>

</body>
</html>
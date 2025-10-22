<!--===== FOOTER AREA STARTS =======-->
<footer class="vl-footer-bg-1">
    <div class="container">
        <div class="row">
            <!-- Logo & Description & Social -->
            <div class="col-lg-4 col-md-6">
                <div class="vl-footer-widget-1 mb-30">
                    <div class="vl-footer-logo">
                        <a href="index.php"><img src="assets/img/logo/sersed_logo.webp" alt=""></a>
                    </div>
                    <div class="vl-footer-content">
                        <p><?= nl2br(t('footer_description')) ?></p>
                    </div>
                    <div class="vl-footer-social-1">
                        <ul>
                            <li><a href="https://www.facebook.com/sersedromork/?locale=tr_TR" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="https://www.instagram.com/sersedss/" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4 col-md-6">
                <div class="vl-footer-widget-2 pl-90 mb-30">
                    <h3 class="title"><?= t('footer_quick_links_title') ?></h3>
                    <div class="vl-footer-menu">
                        <ul>
                            <li><a href="index.php"><?= t('footer_quick_links_home') ?></a></li>
                            <li><a href="about.php"><?= t('footer_quick_links_about') ?></a></li>
                            <li><a href="#"><?= t('footer_quick_links_products') ?></a></li>
                            <li><a href="blog.php"><?= t('footer_quick_links_blog') ?></a></li>
                            <li><a href="contact.php"><?= t('footer_quick_links_contact') ?></a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6">
                <div class="vl-footer-widget-3 mb-30">
                    <h3 class="title"><?= t('footer_contact_title') ?></h3>

                    <div class="vl-footer-icon-list">
                        <div class="vl-footer-icon">
                            <span><img src="assets/img/icons/vl-footer-ic-1.1.svg" alt="Email Icon"></span>
                        </div>
                        <div class="vl-footer-text">
                            <a href="mailto:<?= t('footer_email') ?>"><?= t('footer_email') ?></a>
                        </div>
                    </div>

                    <div class="vl-footer-icon-list">
                        <div class="vl-footer-icon">
                            <span><img src="assets/img/icons/vl-footer-ic-1.2.svg" alt="Address Icon"></span>
                        </div>
                        <div class="vl-footer-text">
                            <a href="#"><?= nl2br(t('footer_address')) ?></a>
                        </div>
                    </div>

                    <div class="vl-footer-icon-list">
                        <div class="vl-footer-icon">
                            <span><img src="assets/img/icons/vl-footer-2.1.svg" alt="Phone Icon"></span>
                        </div>
                        <div class="vl-footer-text">
                            <a href="tel:+90<?= preg_replace('/\D/', '', t('footer_phone')) ?>"><?= t('footer_phone') ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="vl-copyright copyright-border-1">
            <div class="row">
                <div class="col-md-6">
                    <p class="vl-copyright-text"><?= t('footer_copyright') ?></p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!--===== FOOTER AREA ENDS =======-->

<!--===== Scroll Top =======-->
<div class="paginacontainer">
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>
</div>

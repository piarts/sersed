<!--===== PRELOADER STARTS =======-->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon">
            <?php if (isset($no) && $no == 2): ?>
                <img src="assets/img/preloader/vl-preloader-1.2.png" alt="">
            <?php elseif (isset($no) && $no == 3): ?>
                <img src="assets/img/preloader/vl-preloader-1.3.png" alt="">
            <?php elseif (isset($no) && $no == 4): ?>
                <img src="assets/img/preloader/vl-preloader-1.4.png" alt="">
            <?php elseif (isset($no) && $no == 5): ?>
                <img src="assets/img/preloader/vl-preloader-1.5.png" alt="">
            <?php else: ?>
                <img src="assets/img/preloader/vl-preloader-1.1.gif" alt="">
            <?php endif; ?>
        </div>
    </div>
</div>
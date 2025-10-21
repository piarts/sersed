<?php
// partials/language-switcher.php
?>
<div class="language-switcher">
    <div class="dropdown">
        <button class="lang-btn dropdown-toggle" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <?php if($language->getCurrentLanguage() == 'tr'): ?>
                <img src="assets/img/flags/tr.png" alt="Turkish" class="flag-icon"> TR
            <?php else: ?>
                <img src="assets/img/flags/en.png" alt="English" class="flag-icon"> EN
            <?php endif; ?>
            <i class="fa fa-chevron-down"></i>
        </button>
        <ul class="dropdown-menu" aria-labelledby="languageDropdown">
            <li>
                <a class="dropdown-item <?php echo $language->getCurrentLanguage() == 'tr' ? 'active' : ''; ?>"
                   href="?lang=tr">
                    <img src="assets/img/flags/tr.png" alt="Turkish" class="flag-icon"> Türkçe
                </a>
            </li>
            <li>
                <a class="dropdown-item <?php echo $language->getCurrentLanguage() == 'en' ? 'active' : ''; ?>"
                   href="?lang=en">
                    <img src="assets/img/flags/en.png" alt="English" class="flag-icon"> English
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
    .language-switcher {
        position: relative;
        z-index: 1000;
    }

    .lang-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 15px;
        border-radius: 25px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .lang-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-color: rgba(255, 255, 255, 0.3);
    }

    .flag-icon {
        width: 20px;
        height: 15px;
        border-radius: 2px;
        object-fit: cover;
    }

    .dropdown-menu {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        min-width: 120px;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        font-size: 14px;
        color: #333;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: rgba(0, 0, 0, 0.05);
        color: #333;
    }

    .dropdown-item.active {
        background: rgba(0, 123, 255, 0.1);
        color: #007bff;
        font-weight: 500;
    }

    .dropdown-item.active:hover {
        background: rgba(0, 123, 255, 0.2);
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .lang-btn {
            padding: 6px 12px;
            font-size: 13px;
        }

        .flag-icon {
            width: 18px;
            height: 13px;
        }
    }
</style>
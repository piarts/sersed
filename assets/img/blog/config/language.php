<?php
// config/language.php
session_start();

class Language {
    private $lang;
    private $translations;

    public function __construct($lang = 'tr') {
        $this->setLanguage($lang);
        $this->loadTranslations();
    }

    public function setLanguage($lang) {
        $allowedLangs = ['tr', 'en', 'ar', 'ru'];
        if (in_array($lang, $allowedLangs)) {
            $this->lang = $lang;
        } else {
            $this->lang = 'tr';
        }
        $_SESSION['lang'] = $this->lang;
    }

    public function getCurrentLanguage() {
        return $this->lang;
    }

    private function loadTranslations() {
        $file = __DIR__ . '/languages/' . $this->lang . '.php';
        if (file_exists($file)) {
            $this->translations = include $file;
        } else {
            $this->translations = [];
        }
    }

    public function translate($key) {
        return $this->translations[$key] ?? $key;
    }
} // <<-- Bu kapanış süslü parantez (Class'a ait) eksikti!

// Dil belirleme
if (isset($_GET['lang'])) {
    // URL'den dil gelirse öncelik bu
    $selectedLang = $_GET['lang'];
    $_SESSION['lang'] = $selectedLang;
} else if (isset($_SESSION['lang'])) {
    // Session'da dil varsa onu al
    $selectedLang = $_SESSION['lang'];
} else {
    // Hiç dil yoksa kesin Türkçe ata
    $selectedLang = 'tr';
    $_SESSION['lang'] = $selectedLang;
}

$language = new Language($selectedLang);
$GLOBALS['lang'] = $language;

function t($key) {
    return $GLOBALS['lang']->translate($key);
}
?>
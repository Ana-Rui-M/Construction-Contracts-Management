<?php
// Language System for CCM
// Copyright: Anacleto Melo

// Default language is Portuguese
$defaultLang = 'pt';

// Available languages
$availableLanguages = ['pt' => 'Português', 'en' => 'English'];

// Set language from session, cookie, or default
if (isset($_SESSION['lang']) && isset($availableLanguages[$_SESSION['lang']])) {
    $currentLang = $_SESSION['lang'];
} elseif (isset($_COOKIE['lang']) && isset($availableLanguages[$_COOKIE['lang']])) {
    $currentLang = $_COOKIE['lang'];
    $_SESSION['lang'] = $currentLang;
} else {
    $currentLang = $defaultLang;
    $_SESSION['lang'] = $currentLang;
}

// Function to change language
function setLanguage($lang) {
    global $availableLanguages;
    if (isset($availableLanguages[$lang])) {
        $_SESSION['lang'] = $lang;
        setcookie('lang', $lang, time() + (86400 * 30), '/'); // 30 days
        return true;
    }
    return false;
}

// Load translation file
function t($key) {
    global $currentLang;
    
    static $translations = [];
    
    if (empty($translations[$currentLang])) {
        $langFile = __DIR__ . '/../lang/' . $currentLang . '.php';
        if (file_exists($langFile)) {
            $translations[$currentLang] = include $langFile;
        } else {
            $translations[$currentLang] = [];
        }
    }
    
    return $translations[$currentLang][$key] ?? $key;
}

// Handle language change request
if (isset($_GET['lang']) && in_array($_GET['lang'], array_keys($availableLanguages))) {
    setLanguage($_GET['lang']);
    // Redirect to remove lang parameter from URL
    $redirectUrl = strtok($_SERVER['REQUEST_URI'], '?');
    header("Location: " . $redirectUrl);
    exit();
}
?>

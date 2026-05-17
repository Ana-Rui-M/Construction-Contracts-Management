<?php
// Language Switcher Component
if (!isset($currentLang) || !isset($availableLanguages)) {
    require_once __DIR__ . '/lang.php';
}
?>

<div class="language-switcher">
    <div class="dropdown">
        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-globe"></i> <?php echo $availableLanguages[$currentLang]; ?>
        </button>
        <ul class="dropdown-menu">
            <?php foreach ($availableLanguages as $code => $name): ?>
                <li>
                    <a class="dropdown-item <?php echo $currentLang == $code ? 'active' : ''; ?>" 
                       href="?lang=<?php echo $code; ?>">
                        <?php echo $name; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<style>
.language-switcher {
    position: fixed;
    top: 10px;
    right: 10px;
    z-index: 9999;
}
</style>

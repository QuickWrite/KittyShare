<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

$GLOBALS['__kittyshare_base'] = $baseUrl ?? '';
renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_NOT_FOUND_TITLE));
?>
<main>
    <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NOT_FOUND_HEADING)) ?></h1>
    <p><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NOT_FOUND_HINT)) ?></p>
</main>
<?php
renderFooter($translationManager);

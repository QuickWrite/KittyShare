<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var \KittyShare\Model\Share $share
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_INVALID_PATH_TITLE));
?>
<main>
    <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_INVALID_PATH_HEADING)) ?></h1>

    <p><a href="<?= l('/share/' . htmlspecialchars($share->id)) ?>"><?= e($translationManager->get(TranslationKeys::COMMON_BACK_TO_ROOT)) ?></a></p>
</main>
<?php
renderFooter($translationManager);

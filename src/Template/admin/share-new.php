<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var string $relativePath
 * @var string $filepath
 * @var string $baseUrl
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

$GLOBALS['__kittyshare_base'] = $baseUrl;

$parent = dirname($relativePath);
$browseUrl = '/admin/browse';
if ($parent !== '' && $parent !== '.') {
    $browseUrl .= '/' . implode(
        '/',
        array_map('rawurlencode', explode('/', $parent)),
    );
}

renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_NEW_TITLE));
?>
<main>
    <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NEW_TITLE)) ?></h1>

    <p><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NEW_SELECTED_PATH)) ?> <code class="path"><?= e($filepath) ?></code></p>

    <p class="margin-top-3"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NEW_CONFIRM)) ?></p>

    <form method="post" action="<?= l('/admin/shares') ?>" class="margin-top-3 margin-bottom-3">
        <input type="hidden" name="filepath" value="<?= e($filepath) ?>" />
        <button type="submit" class="button"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NEW_CREATE_BUTTON)) ?></button>
    </form>

    <p class="margin-top-3">
        <a href="<?= l(e($browseUrl)) ?>"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_NEW_CANCEL)) ?></a>
    </p>

    <p class="margin-top-3">
        <a href="<?= l('/admin') ?>"><?= e($translationManager->get(TranslationKeys::COMMON_BACK_TO_ADMIN)) ?></a>
    </p>
</main>
<?php
renderFooter($translationManager);

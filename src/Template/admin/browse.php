<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var string $root
 * @var string $directoryPath
 * @var string $relativePath
 * @var string $baseUrl
 * @var list<array{
 *     name: string,
 *     isDir: bool,
 *     relativePath: string
 * }> $entries
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

$GLOBALS['__kittyshare_base'] = $baseUrl;
renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_ADMIN_BROWSE_TITLE));
?>
<main>
    <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_BROWSE_TITLE)) ?></h1>

    <p><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_BROWSE_BROWSING)) ?> <?= e($directoryPath) ?></p>

    <p class="margin-top-3 margin-bottom-3">
        <a href="<?= l('/admin/shares/new?path=' . rawurlencode($relativePath === '' ? '/' : $relativePath)) ?>"><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_BROWSE_SELECT_FOLDER)) ?></a>
    </p>

    <?php
    $entryBaseUrl = $baseUrl . '/admin/browse';
    $backUrl = '/admin/browse';
    $selectBaseUrl = l('/admin/shares/new');
    require __DIR__ . '/../partials/directory-list.php';
    ?>

    <p class="margin-top-3">
        <a href="<?= l('/admin') ?>"><?= e($translationManager->get(TranslationKeys::COMMON_BACK_TO_ADMIN)) ?></a>
    </p>
</main>
<?php
renderFooter($translationManager);

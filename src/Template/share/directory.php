<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var \KittyShare\Model\Share $share
 * @var string $base
 * @var string $baseUrl
 * @var string $relativePath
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

$shareUrl = '/share/' . rawurlencode((string) $share->id);

if (\KittyShare\Manager\ConfigManager::get()->metaOgMode !== 'none') {
    $fileCount = 0;
    $dirCount = 0;
    foreach ($entries as $entry) {
        if ($entry['isDir']) {
            $dirCount++;
        } else {
            $fileCount++;
        }
    }

    $fileDescription = $fileCount === 1
        ? $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_SINGLE)
        : $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FILE_PLURAL, (string) $fileCount);

    $dirDescription = $dirCount === 1
        ? $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_SINGLE)
        : $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_FOLDER_PLURAL, (string) $dirCount);

    if ($fileCount === 0 && $dirCount === 0) {
        $ogDescription = $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_EMPTY);
    } elseif ($dirCount === 0) {
        $ogDescription = $fileDescription;
    } elseif ($fileCount === 0) {
        $ogDescription = $dirDescription;
    } else {
        $ogDescription = $fileDescription
            . $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_SEPARATOR)
            . $dirDescription;
    }

    $ogUrl = null;

    renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_TITLE, $base), [
        'ogTitle' => $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_OG_TITLE, $base),
        'ogDescription' => $ogDescription,
        'ogUrl' => $ogUrl,
    ]);
} else {
    renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_TITLE, $base));
}
?>
<main>
    <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_DIRECTORY_HEADING, $base)) ?></h1>

    <?php
    $entryBaseUrl = l($shareUrl);
    $backUrl = $shareUrl;
    $selectBaseUrl = null;
    require __DIR__ . '/../partials/directory-list.php';
    ?>
</main>
<?php
renderFooter($translationManager);

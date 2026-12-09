<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var \KittyShare\Model\Share $share
 * @var string $baseUrl
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

$GLOBALS['__kittyshare_base'] = $baseUrl;

$shareLink = '/share/' . rawurlencode($share->id);

renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SHARE_DETAIL_TITLE));
?>
<main>
    <div class="left-right">
        <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_DETAIL_TITLE)) ?></h1>

        <form method="post" action="<?= l('/admin/shares/' . e($share->id) . '/delete') ?>" class="margin-top-3">
            <button type="submit" class="button bg-danger-hover"><?= e($translationManager->get(TranslationKeys::COMMON_DELETE)) ?></button>
        </form>
    </div>

    <p class="margin-top-3">
        <span class="infopoint"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_DETAIL_LINK)) ?></span> <a href="<?= l($shareLink) ?>"><?= e(l($shareLink)) ?></a>
    </p>

    <p><span class="infopoint"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_DETAIL_PATH)) ?></span> <code class="path"><?= e($share->filepath) ?></code></p>

    <p><span class="infopoint"><?= e($translationManager->get(TranslationKeys::PAGE_SHARE_DETAIL_STATUS)) ?></span>
        <?php if ($share->isRevoked()): ?>
            <span class="pill pill--revoked right"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_REVOKED)) ?></span>
        <?php elseif ($share->isExpired()): ?>
            <span class="pill pill--expired right"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_EXPIRED)) ?></span>
        <?php else: ?>
            <span class="pill pill--active right"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_ACTIVE)) ?></span>
        <?php endif; ?>
    </p>

    <?php if ($share->isRevoked()): ?>
        <form method="post" action="<?= l('/admin/shares/' . e($share->id) . '/unrevoke') ?>" class="margin-top-6">
            <button type="submit" class="button bg-warning-hover"><?= e($translationManager->get(TranslationKeys::COMMON_UNREVOKE)) ?></button>
        </form>
    <?php else: ?>
        <form method="post" action="<?= l('/admin/shares/' . e($share->id) . '/revoke') ?>" class="margin-top-6">
            <button type="submit" class="button bg-warning-hover"><?= e($translationManager->get(TranslationKeys::COMMON_REVOKE)) ?></button>
        </form>
    <?php endif; ?>

    <p class="margin-top-3">
        <a href="<?= l('/admin') ?>"><?= e($translationManager->get(TranslationKeys::COMMON_BACK_TO_ADMIN)) ?></a>
    </p>
</main>
<?php
renderFooter($translationManager);

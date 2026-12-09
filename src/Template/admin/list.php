<?php
use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var \KittyShare\Model\User $user
 * @var list<\KittyShare\Model\Share> $shares
 * @var string $baseUrl
 * @var string|null $shareBaseUrl
 */
?>
<?php
require_once __DIR__ . '/../partials/base.php';

$GLOBALS['__kittyshare_base'] = $baseUrl;
renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_ADMIN_TITLE));
?>
<main>
    <div class="left-right">
        <div>
            <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_TITLE)) ?></h1>

            <p>
                <?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_WELCOME, $user->username)) ?>
            </p>
        </div>

        <p>
            <a href="<?= l('/admin/browse') ?>" class="button"><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_CREATE_NEW_SHARE)) ?></a>
        </p>
    </div>

    <h2 class="subtitle"><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_YOUR_SHARES)) ?></h2>

    <?php if ($shares !== []): ?>
        <ul class="directory-list">
            <?php foreach ($shares as $share): ?>
                <li class="directory-list--item">
                    <?php
                        $isActive = !($share->isRevoked() || $share->isExpired());
                    ?>

                    <?php if ($share->isRevoked()): ?>
                        <span class="pill pill--revoked"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_REVOKED)) ?></span>
                    <?php elseif ($share->isExpired()): ?>
                        <span class="pill pill--expired"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_EXPIRED)) ?></span>
                    <?php else: ?>
                        <span class="pill pill--active"><?= e($translationManager->get(TranslationKeys::COMMON_STATUS_ACTIVE)) ?></span>
                    <?php endif; ?>

                    <?php if ($isActive): ?>
                    <?php
                        $shareLink = '/share/' . rawurlencode($share->id);

                        if (($shareBaseUrl ?? null) !== null && $shareBaseUrl !== '') {
                            $shareLink = $shareBaseUrl . $shareLink;
                        }
                    ?>
                    <a href="<?= l($shareLink) ?>">
                    <?php endif; ?>
                        <?= e(basename($share->filepath) !== '' ? basename($share->filepath) : $share->filepath) ?>
                    <?php if ($isActive): ?>
                    </a>
                    <?php endif; ?>

                    <span class="right"><a href="<?= l('/admin/shares/' . e($share->id)) ?>"><?= e($translationManager->get(TranslationKeys::COMMON_EDIT)) ?></a></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p><?= e($translationManager->get(TranslationKeys::PAGE_ADMIN_NO_SHARES)) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= l('/logout') ?>" class="margin-top-6">
        <button type="submit" class="button bg-danger-hover"><?= e($translationManager->get(TranslationKeys::COMMON_LOGOUT)) ?></button>
    </form>
</main>
<?php
renderFooter($translationManager);

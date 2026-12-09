<?php

use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var ?array{
 *        'username'?: 'empty'|'invalid',
 *        'password'?: 'empty'|'invalid',
 *        'credentials'?: 'invalid'
 * }                               $errors The errors that are currently present
 * @var ?array{'username'?: string} $values The values the user has provided before
 */

$errors ??= [];
$values ??= [];

require_once __DIR__ . '/../partials/base.php';
require_once __DIR__ . '/../partials/form-error.php';

$GLOBALS['__kittyshare_base'] = $baseUrl ?? '';
renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_LOGIN_TITLE));
?>
<main class="content-center">
    <form method="post" class="form">
        <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_LOGIN_TITLE)) ?></h1>

        <div class="form--item">
            <label for="username"><?= e($translationManager->get(TranslationKeys::FORM_LABEL_USERNAME)) ?></label>
            <input
                type="text"
                id="username"
                name="username"
                class="text-input"
                placeholder="<?= e($translationManager->get(TranslationKeys::FORM_PLACEHOLDER_USERNAME)) ?>"
                value="<?= e($values['username'] ?? '') ?>"
                autocomplete="username"
                required />
            <?= print_error($translationManager, TranslationKeys::FORM_FIELD_USERNAME, $errors['username'] ?? null) ?>
        </div>

        <div class="form--item">
            <label for="password"><?= e($translationManager->get(TranslationKeys::FORM_LABEL_PASSWORD)) ?></label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="<?= e($translationManager->get(TranslationKeys::FORM_FIELD_PASSWORD)) ?>"
                class="text-input"
                autocomplete="current-password"
                required />
            <?= print_error($translationManager, TranslationKeys::FORM_FIELD_PASSWORD, $errors['password'] ?? null) ?>
        </div>

        <?php if (isset($errors['credentials'])): ?>
            <?= print_error($translationManager, TranslationKeys::FORM_FIELD_CREDENTIALS, $errors['credentials']) ?>
        <?php endif; ?>

        <button type="submit" class="button"><?= e($translationManager->get(TranslationKeys::COMMON_LOGIN)) ?></button>
    </form>
</main>
<?php
renderFooter($translationManager);

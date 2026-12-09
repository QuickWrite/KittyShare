<?php

use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @var TranslationManager $translationManager The translations to use.
 * @var ?array{'username'?: 'empty', 'password'?: 'empty'} $errors The errors that are currently present
 * @var ?array{'username'?: string} $values                        The values the user has provided before
 */
$errors ??= [];
$values ??= [];

require_once __DIR__ . '/../partials/base.php';
require_once __DIR__ . '/../partials/form-error.php';

$GLOBALS['__kittyshare_base'] = $baseUrl ?? '';

renderHeader($translationManager, $translationManager->get(TranslationKeys::PAGE_SETUP_TITLE));
?>
<main class="content-center">
    <form method="post" class="form">
        <h1 class="title"><?= e($translationManager->get(TranslationKeys::PAGE_SETUP_TITLE)) ?></h1>

        <div class="form--item">
            <label for="username"><?= e($translationManager->get(TranslationKeys::FORM_LABEL_USERNAME)) ?></label>
            <input
                type="text"
                id="username"
                name="username"
                class="text-input"
                placeholder="<?= e($translationManager->get(TranslationKeys::FORM_PLACEHOLDER_USERNAME)) ?>"
                value="<?= e($values['username'] ?? '') ?>"
                required
            />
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
                required
            />
            <?= print_error($translationManager, TranslationKeys::FORM_FIELD_PASSWORD, $errors['password'] ?? null) ?>
        </div>

        <button type="submit" class="button"><?= e($translationManager->get(TranslationKeys::PAGE_SETUP_CREATE_ACCOUNT)) ?></button>
    </form>
</main>
<?php
renderFooter($translationManager);

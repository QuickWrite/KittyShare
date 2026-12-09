<?php

use KittyShare\Manager\TranslationManager;
use KittyShare\Translations\TranslationKeys;

/**
 * @param TranslationManager     $translationManager The translations to use.
 * @param TranslationKeys        $field              The translation key for the field that should be printed.
 * @param 'empty'|'invalid'|null $error              The error that should be printed.
 */
function print_error(
    TranslationManager $translationManager,
    TranslationKeys $field,
    ?string $error,
): string {
    if ($error === null) {
        return '';
    }

    $fieldName = $translationManager->get($field);

    $message = match ($error) {
        'empty' => $translationManager->get(TranslationKeys::FORM_ERROR_EMPTY, $fieldName),
        'invalid' => $translationManager->get(TranslationKeys::FORM_ERROR_INVALID, $fieldName),
    };

    return '<span class="error">' . e($message) . '</span>';
}

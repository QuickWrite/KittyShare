<?php

namespace KittyShare\Translations;

use KittyShare\Http\Request;

/**
 * Resolves every request to one statically configured language.
 */
final readonly class ConfiguredLanguageResolver implements LanguageResolver
{
    public function __construct(
        private Language $language,
    ) {
    }

    public function resolve(Request $request): Language
    {
        return $this->language;
    }
}

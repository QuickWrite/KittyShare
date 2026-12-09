<?php

namespace KittyShare\Translations;

use KittyShare\Http\Request;

/**
 * Resolves the language that should be used for a request.
 *
 * Implementations can choose a configured language, inspect request headers,
 * or combine multiple strategies without changing the rest of the application.
 */
interface LanguageResolver
{
    public function resolve(Request $request): Language;
}

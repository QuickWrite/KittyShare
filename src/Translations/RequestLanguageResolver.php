<?php

namespace KittyShare\Translations;

use KittyShare\Http\Request;

/**
 * Resolves the language from the request's Accept-Language header.
 *
 * When the request does not contain a supported language, the configured
 * fallback resolver determines the language instead.
 */
final readonly class RequestLanguageResolver implements LanguageResolver
{
    public function __construct(
        private LanguageResolver $fallback,
    ) {
    }

    public function resolve(Request $request): Language
    {
        $header = $request->header('Accept-Language');

        if ($header === null || trim($header) === '') {
            return $this->fallback->resolve($request);
        }

        $best = null;
        $bestQuality = 0.0;

        foreach (explode(',', $header) as $entry) {
            [$tag, $quality] = $this->parseEntry($entry);
            $language = $this->match($tag);

            if ($language !== null && $quality > $bestQuality) {
                $best = $language;
                $bestQuality = $quality;
            }
        }

        return $best ?? $this->fallback->resolve($request);
    }

    /**
     * Splits a single Accept-Language entry into its tag and quality.
     *
     * @param string $entry One comma-separated Accept-Language entry.
     * @return array{string, float} The normalized tag and its quality value.
     */
    private function parseEntry(string $entry): array
    {
        $segments = explode(';', $entry);
        $tag = strtolower(str_replace('_', '-', trim(array_shift($segments))));
        $quality = 1.0;

        foreach ($segments as $segment) {
            [$name, $value] = array_pad(explode('=', $segment, 2), 2, '');

            if (strtolower(trim($name)) === 'q') {
                $quality = is_numeric(trim($value)) ? (float) trim($value) : 0.0;
            }
        }

        return [$tag, $quality];
    }

    /**
     * Matches a tag or its primary subtag against the supported languages.
     *
     * @param string $tag The normalized language tag, e.g. "en-gb".
     * @return Language|null The supported language, or null when none matches.
     */
    private function match(string $tag): ?Language
    {
        return Language::tryFrom($tag)
            ?? Language::tryFrom(explode('-', $tag, 2)[0]);
    }
}

<?php

namespace KittyShare\Translations;

enum Language: string
{
    case EN = 'en';
    case DE = 'de';

    /** Language used when no other language is configured. */
    public const DEFAULT = self::EN;
}

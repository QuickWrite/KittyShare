<?php

namespace KittyShare\Translations;

enum Language: string
{
    case EN = 'en';

    /** Language used when no other language is configured. */
    public const DEFAULT = self::EN;
}

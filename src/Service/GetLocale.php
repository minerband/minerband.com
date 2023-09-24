<?php

namespace App\Service;

use Symfony\Component\Intl\Locale;

class GetLocale
{
    public static function getLocale($locale): string
    {
        return Locale::getPrimaryLanguage($locale);
    }
}
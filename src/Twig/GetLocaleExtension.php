<?php

namespace App\Twig;

use App\Service\GetLocale;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class GetLocaleExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('getLocale', [$this, 'getLocale']),
        ];
    }

    public function getLocale(string $locale): string
    {
        return GetLocale::getLocale($locale);
    }
}
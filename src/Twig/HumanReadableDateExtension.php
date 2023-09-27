<?php

namespace App\Twig;

use Carbon\Carbon;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class HumanReadableDateExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('dateHR', [$this, 'dateHR']),
        ];
    }

    public function dateHR(string $date): string
    {
        $carbonDate = Carbon::parse($date);

        return $carbonDate->diffForHumans();
    }
}
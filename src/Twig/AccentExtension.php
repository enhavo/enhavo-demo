<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class AccentExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('accent', [$this, 'accent'], ['pre_escape' => 'html', 'is_safe' => ['html']]),
        ];
    }

    public function accent($string): string
    {
        if (null === $string) {
            return '';
        }

        return preg_replace('/\*([^*]+)\*/u', '<em class="theme-serif">$1</em>', (string) $string);
    }
}

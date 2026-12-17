<?php

namespace App\Twig;

use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class PictureExtension extends AbstractExtension
{
    public function __construct(
        private readonly RequestStack $requestStack,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('picture_parameter', [$this, 'getPictureParameter']),
        ];
    }

    public function getPictureParameter(?array $picture, string $name): ?string
    {
        $parameters = $picture['parameters'] ?? [];
        $locale = $this->requestStack->getCurrentRequest()?->getLocale();

        return ($parameters[$name . '_' . $locale] ?? null) ?: ($parameters[$name] ?? null);
    }
}

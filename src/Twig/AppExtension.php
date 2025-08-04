<?php

namespace App\Twig;

use App\Service\TextService;
use Twig\Extension\AbstractExtension;

class AppExtension extends AbstractExtension
{
    private $textService;

    public function __construct(TextService $textService)
    {
        $this->textService = $textService;
    }

    public function getFilters()
    {
        return [
            new \Twig\TwigFilter('truncate', [$this, 'truncate']),
        ];
    }

    public function truncate(string $text, int $length = 100, string $separator = '...')
    {
        return $this->textService->truncate($text, $length, $separator);
    }
}

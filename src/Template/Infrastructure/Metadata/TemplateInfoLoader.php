<?php

namespace Ivy\Template\Infrastructure\Metadata;

use Exception;
use Ivy\Template\Infrastructure\Service\TemplateService;

class TemplateInfoLoader
{
    /**
     * @return array<string, mixed>|null
     *
     * @throws Exception
     */
    public function load(string $url): ?array
    {
        return TemplateService::parseJson($url.DIRECTORY_SEPARATOR.'composer.json');
    }
}

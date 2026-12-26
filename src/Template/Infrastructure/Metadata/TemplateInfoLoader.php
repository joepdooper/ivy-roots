<?php

namespace Ivy\Template\Infrastructure\Metadata;

use Ivy\Shared\Infrastructure\Metadata\PackageInfoLoader;
use Ivy\Template\Infrastructure\Service\TemplateService;

class TemplateInfoLoader extends PackageInfoLoader
{
    protected static function getServiceClass(): string
    {
        return TemplateService::class;
    }
}

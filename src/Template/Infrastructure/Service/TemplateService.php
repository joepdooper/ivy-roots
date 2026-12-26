<?php

namespace Ivy\Template\Infrastructure\Service;

use Ivy\Shared\Infrastructure\Service\PackageService;
use Ivy\Template\Domain\Entity\Template;

class TemplateService extends PackageService
{
    protected static function getBasePathConstant(): string
    {
        return 'TEMPLATES_PATH';
    }

    protected static function getEntityClass(): string
    {
        return Template::class;
    }
}

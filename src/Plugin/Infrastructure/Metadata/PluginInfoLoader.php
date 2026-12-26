<?php

namespace Ivy\Plugin\Infrastructure\Metadata;

use Ivy\Plugin\Infrastructure\Service\PluginService;
use Ivy\Shared\Infrastructure\Metadata\PackageInfoLoader;

class PluginInfoLoader extends PackageInfoLoader
{
    protected static function getServiceClass(): string
    {
        return PluginService::class;
    }
}

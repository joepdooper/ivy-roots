<?php

namespace Ivy\Plugin\Infrastructure\Service;

use Ivy\Plugin\Domain\Entity\Plugin;
use Ivy\Shared\Core\Path;
use Ivy\Shared\Infrastructure\Service\PackageService;

class PluginService extends PackageService
{
    protected static function getBasePathConstant(): string
    {
        return 'PLUGINS_PATH';
    }

    protected static function getEntityClass(): string
    {
        return Plugin::class;
    }

    /**
     * @throws \Exception
     */
    public static function getCollectionDirectory(string $pluginUrl): ?string
    {
        if (! is_dir(Path::get('PLUGINS_PATH').basename($pluginUrl).DIRECTORY_SEPARATOR.'collection')) {
            throw new \Exception('Invalid collection directory');
        }

        return Path::get('PLUGINS_PATH').basename($pluginUrl).DIRECTORY_SEPARATOR.'collection'.DIRECTORY_SEPARATOR;
    }
}

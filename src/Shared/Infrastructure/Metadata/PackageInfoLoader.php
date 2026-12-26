<?php

namespace Ivy\Shared\Infrastructure\Metadata;

use Exception;

abstract class PackageInfoLoader
{
    abstract protected static function getServiceClass(): string;

    /**
     * @return array<string, mixed>|null
     *
     * @throws Exception
     */
    public function load(string $url): ?array
    {
        $serviceClass = static::getServiceClass();

        return $serviceClass::parseJson($url.DIRECTORY_SEPARATOR.'composer.json');
    }
}

<?php

namespace Ivy\Shared\Infrastructure\Service;

use Exception;
use Ivy\Shared\Core\Path;
use Symfony\Component\HttpFoundation\File\File;

abstract class PackageService
{
    abstract protected static function getBasePathConstant(): string;

    abstract protected static function getEntityClass(): string;

    /**
     * Check whether a file exists inside the package directory.
     *
     * @throws Exception
     */
    public static function exists(string $path): bool
    {
        $basePath = rtrim(Path::get(static::getBasePathConstant()), DIRECTORY_SEPARATOR);
        $fullPath = $basePath.DIRECTORY_SEPARATOR.ltrim($path, DIRECTORY_SEPARATOR);

        if (! is_file($fullPath)) {
            return false;
        }

        $realPath = realpath($fullPath);

        if ($realPath === false || ! str_starts_with(
            $realPath,
            $basePath.DIRECTORY_SEPARATOR
        )) {
            throw new Exception('Invalid file path: '.$path);
        }

        return true;
    }

    /**
     * @return array<string, mixed>|null
     *
     * @throws Exception
     */
    public static function parseJson(string $path): ?array
    {
        $file = self::getRealPath(Path::get(static::getBasePathConstant()).trim($path));

        if (! $file) {
            throw new Exception('No JSON file found: '.$path);
        }

        $content = file_get_contents($file);

        if (! $content) {
            throw new Exception('JSON file could not be read: '.$path);
        }

        $decoded = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        if (! $decoded) {
            throw new Exception('Invalid JSON: '.$path);
        }

        return $decoded;
    }

    /**
     * @throws Exception
     */
    public static function getRealPath(string $path): ?string
    {
        $file = new File($path);
        $file = $file->getRealPath();

        if ($file === false || ! str_starts_with($file, Path::get(static::getBasePathConstant()))) {
            throw new Exception('Invalid file path: '.$path);
        }

        return $file;
    }

    public static function getRelativePath(string $path): ?string
    {
        return str_replace(Path::get(static::getBasePathConstant()), '', $path);
    }

    /**
     * @param  array<string>  $dependencies
     * @return array<int<0, max>, string>
     */
    public static function getMissingDependencies(array $dependencies): array
    {
        $entityClass = static::getEntityClass();
        $existing = $entityClass::whereIn('name', $dependencies)->pluck('name')->all()->toArray();

        return array_values(array_diff($dependencies, $existing));
    }
}

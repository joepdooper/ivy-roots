<?php

namespace Ivy\Template\Infrastructure\Service;

use Exception;
use Ivy\Shared\Core\Path;
use Ivy\Template\Domain\Entity\Template;
use Symfony\Component\HttpFoundation\File\File;

class TemplateService
{
    /**
     * Check whether a file exists inside the templates' directory.
     *
     * @throws Exception
     */
    public static function exists(string $path): bool
    {
        $basePath = rtrim(Path::get('TEMPLATES_PATH'), DIRECTORY_SEPARATOR);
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
        $file = self::getRealPath(Path::get('TEMPLATES_PATH').trim($path));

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

        if ($file === false || ! str_starts_with($file, Path::get('TEMPLATES_PATH'))) {
            throw new Exception('Invalid file path: '.$path);
        }

        return $file;
    }

    /**
     * @param  list<string>  $dependencies
     * @return array<int<0, max>, string>
     */
    public static function getMissingDependencies(array $dependencies): array
    {
        $existing = Template::whereIn('name', $dependencies)->pluck('name')->all()->toArray();

        return array_values(array_diff($dependencies, $existing));
    }
}

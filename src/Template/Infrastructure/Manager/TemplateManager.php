<?php

namespace Ivy\Template\Infrastructure\Manager;

use Exception;
use Ivy\Shared\Core\Path;
use Ivy\Shared\Domain\Enum\Status;
use Ivy\Template\Application\Contracts\TemplateInterface;
use Ivy\Template\Domain\Entity\Template;
use Ivy\Template\Domain\Exception\TemplateException;
use Ivy\User\Application\Service\AuthService;
use Ivy\User\Domain\Exception\AuthorizationException;

class TemplateManager
{
    private static ?Template $baseTemplate = null;

    private static ?Template $subTemplate = null;

    private static bool $initialized = false;

    /** @var array<string, string> */
    private static array $cache = [];

    /** @var array<string, bool> */
    private static array $registered = [];

    public static function getBaseTemplate(): ?string
    {
        return self::$baseTemplate ?: null;
    }

    public static function getSubTemplate(): ?string
    {
        return self::$subTemplate ?: null;
    }

    public static function init(bool $forceRefresh = false): void
    {
        if (self::$initialized && ! $forceRefresh) {
            return;
        }

        self::$baseTemplate = Template::where('type', 'base')->where('active', 1)->first();
        self::$subTemplate = Template::where('type', 'sub')->where('active', 1)->first();

        if ($forceRefresh) {
            self::$cache = [];
            self::$registered = [];
        }

        self::$initialized = true;
    }

    public static function register(AuthService $auth): void
    {
        foreach ([self::$baseTemplate, self::$subTemplate] as $template) {
            if (! $template || ! $template->interface) {
                continue;
            }

            $class = $template->interface;

            if (isset(self::$registered[$class])) {
                continue;
            }

            if (! class_exists($class)) {
                throw new \RuntimeException(
                    "Template class [$class] does not exist."
                );
            }

            if (! is_a($class, TemplateInterface::class, true)) {
                throw new \RuntimeException(
                    "Template class [$class] must implement ".TemplateInterface::class.'.'
                );
            }

            /** @var TemplateInterface $template */
            $template = new $class;

            $template->register($auth);

            self::$registered[$class] = true;
        }
    }

    /**
     * @throws TemplateException
     */
    public static function install(Template $template): void
    {
        $template->authorize('install');

        if (! class_exists($template->interface)) {
            throw new TemplateException("class {$template->interface} not found", $template->name);
        }

        $instance = new $template->interface;

        if (! $instance instanceof TemplateInterface) {
            throw new TemplateException("must implement {$template->interface}", $template->name);
        }

        try {
            $instance->install();
            $template->fill([
                'status' => Status::INSTALLED,
            ])->save();
        } catch (Exception $exception) {
            $template->update([
                'status' => Status::FAILED,
            ]);
            throw new TemplateException($exception->getMessage(), $template->name);
        }
    }

    /**
     * @throws TemplateException
     */
    public static function uninstall(Template $template): void
    {
        $template->authorize('uninstall');

        if (! class_exists($template->interface)) {
            throw new TemplateException("class {$template->interface} not found", $template->name);
        }

        $instance = new $template->interface;

        if (! $instance instanceof TemplateInterface) {
            throw new TemplateException("must implement {$template->interface}", $template->name);
        }

        try {
            $instance->uninstall();
            $template->delete();
        } catch (Exception $exception) {
            throw new TemplateException($exception->getMessage(), $template->name);
        }
    }

    /**
     * Activate this template and deactivate all other templates of the same type.
     *
     * @throws TemplateException|AuthorizationException
     */
    public static function activate(Template $template): void
    {
        $template->authorize('update');

        Template::where('type', $template->type)
            ->where('active', 1)
            ->update(['active' => 0]);

        $template->fill(['active' => 1])->save();

        self::init(true);
    }

    public static function file(string $filename): string
    {
        if (isset(self::$cache[$filename])) {
            return self::$cache[$filename];
        }

        $paths = [];
        if (self::$subTemplate) {
            $paths[] = Path::get('TEMPLATES_PATH').self::$subTemplate->url;
        }
        if (self::$baseTemplate) {
            $paths[] = Path::get('TEMPLATES_PATH').self::$baseTemplate->url;
        }

        foreach ($paths as $path) {
            if (! $path) {
                continue;
            }

            $fullPath = $path.DIRECTORY_SEPARATOR.$filename;

            if (file_exists($fullPath)) {
                $realPath = self::resolveContainedPath($fullPath);

                return self::$cache[$filename] = $realPath;
            }
        }

        $projectPath = Path::get('PROJECT_PATH').$filename;

        if (file_exists($projectPath)) {
            return self::$cache[$filename] = $projectPath;
        }

        return self::$cache[$filename] = $filename;
    }

    /**
     * Resolve a template file path and enforce real-path containment inside TEMPLATES_PATH.
     *
     * @throws Exception
     */
    private static function resolveContainedPath(string $fullPath): string
    {
        $realPath = realpath($fullPath);

        if ($realPath === false || ! str_starts_with(
            $realPath,
            rtrim(Path::get('TEMPLATES_PATH'), DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR
        )) {
            throw new Exception('Invalid template file path: '.$fullPath);
        }

        return $realPath;
    }

    public static function asset(string $filename): string
    {
        $file = self::file($filename);

        $templatesPath = Path::get('TEMPLATES_PATH');

        if (str_starts_with($file, $templatesPath)) {
            return '/'.Path::get('TEMPLATES_FOLDER').ltrim(substr($file, strlen($templatesPath)), '/');
        }

        return ltrim($filename, '/');
    }

    public static function require(string $filename): void
    {
        require self::file($filename);
    }
}

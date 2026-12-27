<?php

namespace Ivy\Shared\Presentation\Controller;

use Ivy\Setting\Domain\Entity\Setting;
use Ivy\Shared\Base\Controller;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Base\Form;
use Ivy\Shared\Core\Path;
use Ivy\Shared\Domain\Enum\Status;
use Ivy\Shared\Infrastructure\Composer\ComposerRunner;
use Ivy\Shared\Infrastructure\Composer\PackagistClient;
use Ivy\Shared\Infrastructure\Service\FileService;
use Ivy\Template\Presentation\View\View;
use Throwable;

/**
 * @property Entity $entity
 */
abstract class PackageController extends Controller
{
    protected Entity $entity;

    protected ComposerRunner $composerRunner;

    public function __construct()
    {
        parent::__construct();
        $this->entity = $this->createEntity();
        $this->composerRunner = new ComposerRunner;
    }

    abstract protected function createEntity(): Entity;

    abstract protected function getEntityClass(): string;

    abstract protected function getManagerClass(): string;

    abstract protected function getPathConstant(): string;

    abstract protected function getExceptionClass(): string;

    abstract protected function getPackageType(): string;

    /**
     * @return class-string<Form>
     */
    abstract protected function getDataFormClass(): string;

    abstract protected function getIndexView(): string;

    abstract protected function getCatalogView(): string;

    /**
     * View variable name for the index list (e.g. 'plugins' or 'templates').
     */
    protected function getIndexVariableName(): string
    {
        return 'entities';
    }

    /**
     * View variable name for the catalog list (default 'catalog').
     */
    protected function getCatalogVariableName(): string
    {
        return 'catalog';
    }

    public function before(): void
    {
        if (! $this->authService->isLoggedIn() && Setting::stashGet('private')?->bool) {
            if (! $this->isAlwaysPublicPath(Path::get('CURRENT_ROUTE'))) {
                $this->redirect('user/login');
            }
        }
    }

    protected function isAlwaysPublicPath(string $path): bool
    {
        $publicPaths = [
            '/user/login',
            '/user/register',
            '/user/reset',
            '/user/logout',
        ];

        return array_any($publicPaths, fn ($publicPath) => str_starts_with($path, $publicPath));

    }

    public function index(): void
    {
        $this->entity->authorize('index');

        $entityClass = $this->getEntityClass();
        $entities = $entityClass::search($this->request)
            ->sort($this->request, 'name')
            ->pages($this->request)
            ->get();

        View::render($this->getIndexView(), [
            $this->getIndexVariableName() => $entities,
        ]);
    }

    public function catalog(): void
    {
        $this->entity->authorize('index');

        $packagist = PackagistClient::getCatalog($this->getPackageType(), $this->request);

        View::render($this->getCatalogView(), [
            $this->getCatalogVariableName() => $packagist['catalog'],
            'pagination' => $packagist['pagination'],
        ]);
    }

    public function add(): void
    {
        $this->entity->authorize('install');

        $package = $this->request->request->get('package');

        try {
            $data = PackagistClient::getPackageData((string) $package);
        } catch (\Exception $exception) {
            $this->flashBag->add('error', $exception->getMessage());

            return;
        }

        $formClass = $this->getDataFormClass();
        $result = (new $formClass)->validate($data);

        if (! $result->valid) {
            foreach ($result->errors as $error) {
                if (is_array($error)) {
                    $this->flashBag->add('error', $error[0]);
                }
            }

            return;
        }

        $entityClass = $this->getEntityClass();
        $entity = $entityClass::firstOrCreate(
            ['package' => $package],
            [
                ...$result->data,
                'status' => Status::DOWNLOADING,
            ]
        );

        $this->composerRunner->require((string) $package);

        $this->flashBag->add(
            'info',
            ucfirst($this->getPackageType()).' is being downloaded. Please wait.'
        );

        $this->redirect($this->getCatalogRedirectPath());
    }

    public function update(Entity|int $entity, mixed $data): void
    {
        if (is_int($entity)) {
            $entityClass = $this->getEntityClass();
            $entity = $entityClass::find($entity);
        }

        $entity->fill($data);

        if (! $entity->isDirty()) {
            return;
        }

        $entity->authorize('update');
        $entity->save();

        $this->afterUpdate($entity, $data);

        $this->flashBag->add(
            'success',
            $this->getUpdatedSuccessfullyMessage($entity)
        );
    }

    public function delete(Entity|int $entity): void
    {
        if (is_int($entity)) {
            $entityClass = $this->getEntityClass();
            $entity = $entityClass::find($entity);
        }

        $entity->authorize('uninstall');

        try {
            $this->composerRunner->remove($entity->package);
            $managerClass = $this->getManagerClass();
            $managerClass::uninstall($entity);

            $this->flashBag->add(
                'success',
                $this->getUninstalledSuccessfullyMessage($entity)
            );
        } catch (Throwable $e) {
            $this->flashBag->add('error', $e->getMessage());
        }

        $this->redirect($this->getIndexRedirectPath());
    }

    /**
     * Poll the installation status. Each poll is a fresh request with a fresh
     * autoloader, so once Composer has downloaded the package the newly
     * installed interface class becomes loadable.
     */
    public function status(Entity|int $entity): void
    {
        if (is_int($entity)) {
            $entityClass = $this->getEntityClass();
            $entity = $entityClass::find($entity);
        }

        if ($entity->status === Status::DOWNLOADING) {
            if (FileService::exists(
                $entity->url.DIRECTORY_SEPARATOR.'composer.json',
                Path::get($this->getPathConstant())
            )) {
                $entity->fill([
                    'status' => Status::DOWNLOADED,
                ])->save();
            }
        }

        if ($entity->status === Status::DOWNLOADED) {
            // Wait until the downloaded package's interface class is autoloadable
            // before trying to install. Composer runs in the background, so its
            // autoloader may not be refreshed yet on this fresh request.
            if (! isset($entity->interface) || ! class_exists($entity->interface)) {
                View::render('include/status.latte', [
                    'status' => $entity->status,
                    'url' => $this->getStatusUrl($entity),
                ]);

                return;
            }

            try {
                $this->checkCompatibility($entity);

                $managerClass = $this->getManagerClass();
                $managerClass::install($entity);

                $this->flashBag->add(
                    'success',
                    $this->getAddedSuccessfullyMessage($entity)
                );
            } catch (Throwable $e) {
                $exceptionClass = $this->getExceptionClass();
                if ($e instanceof $exceptionClass) {
                    $entity->fill([
                        'status' => Status::FAILED,
                    ])->save();
                    $this->flashBag->add('error', $e->getMessage());
                } else {
                    throw $e;
                }
            }

            $this->redirect($this->getCatalogRedirectPath());

            return;
        }

        if ($entity->status === Status::FAILED) {
            $this->redirect($this->getCatalogRedirectPath());

            return;
        }

        View::render('include/status.latte', [
            'status' => $entity->status,
            'url' => $this->getStatusUrl($entity),
        ]);
    }

    /**
     * Verify the package is compatible with Ivy before installation.
     *
     * @throws Throwable
     */
    abstract protected function checkCompatibility(Entity $entity): void;

    /**
     * Hook called after an entity is updated.
     *
     * @param  mixed  $data  The raw data passed to update()
     */
    protected function afterUpdate(Entity $entity, mixed $data): void
    {
        // no-op by default
    }

    /**
     * Success message shown after adding a package.
     */
    protected function getAddedSuccessfullyMessage(Entity $entity): string
    {
        return ucfirst($this->getPackageType()).' added successfully.';
    }

    /**
     * Success message shown after updating a package.
     */
    protected function getUpdatedSuccessfullyMessage(Entity $entity): string
    {
        return ucfirst($this->getPackageType()).' updated successfully.';
    }

    /**
     * Success message shown after uninstalling a package.
     */
    protected function getUninstalledSuccessfullyMessage(Entity $entity): string
    {
        return ucfirst($this->getPackageType()).' uninstalled successfully.';
    }

    /**
     * URL path segment used for redirects (e.g. 'plugin' from 'ivy-plugin').
     */
    protected function getUrlSegment(): string
    {
        return str_replace('ivy-', '', $this->getPackageType());
    }

    protected function getCatalogRedirectPath(): string
    {
        return 'admin/'.$this->getUrlSegment().'/catalog';
    }

    protected function getIndexRedirectPath(): string
    {
        return 'admin/'.$this->getUrlSegment();
    }

    protected function getStatusUrl(Entity $entity): string
    {
        return '/admin/'.$this->getUrlSegment().'/'.$entity->id.'/status';
    }
}

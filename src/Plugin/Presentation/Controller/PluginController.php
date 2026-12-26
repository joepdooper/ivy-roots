<?php

namespace Ivy\Plugin\Presentation\Controller;

use Ivy\Plugin\Application\Contracts\PluginInterface;
use Ivy\Plugin\Domain\Entity\Plugin;
use Ivy\Plugin\Domain\Exception\PluginException;
use Ivy\Plugin\Infrastructure\Manager\PluginManager;
use Ivy\Plugin\Presentation\Form\PluginDataForm;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Domain\Enum\Status;
use Ivy\Shared\Presentation\Controller\PackageController;

class PluginController extends PackageController
{
    protected function createEntity(): Entity
    {
        return new Plugin;
    }

    /**
     * @return class-string<Plugin>
     */
    protected function getEntityClass(): string
    {
        return Plugin::class;
    }

    protected function getManagerClass(): string
    {
        return PluginManager::class;
    }

    protected function getPathConstant(): string
    {
        return 'PLUGINS_PATH';
    }

    protected function getExceptionClass(): string
    {
        return PluginException::class;
    }

    protected function getPackageType(): string
    {
        return 'plugin';
    }

    protected function getDataFormClass(): string
    {
        return PluginDataForm::class;
    }

    protected function getIndexView(): string
    {
        return 'admin/plugin.latte';
    }

    protected function getCatalogView(): string
    {
        return 'admin/plugin.catalog.latte';
    }

    protected function getIndexVariableName(): string
    {
        return 'plugins';
    }

    protected function checkCompatibility(Entity $entity): void
    {
        if (! $entity instanceof Plugin) {
            return;
        }

        if (! isset($entity->interface) || ! class_exists($entity->interface)) {
            $entity->status = Status::FAILED;
            $entity->save();
            throw new PluginException("class {$entity->interface} not found", $entity->name);
        }

        $instance = new $entity->interface;

        if (! $instance instanceof PluginInterface) {
            $entity->status = Status::FAILED;
            $entity->save();
            throw new PluginException('must implement '.PluginInterface::class, $entity->name);
        }
    }

    protected function afterUpdate(Entity $entity, mixed $data): void
    {
        // Plugin-specific post-update behavior (none beyond base save).
    }
}

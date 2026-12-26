<?php

namespace Ivy\Template\Presentation\Controller;

use Ivy\Shared\Base\Entity;
use Ivy\Shared\Presentation\Controller\PackageController;
use Ivy\Template\Application\Asset\AssetPublisher;
use Ivy\Template\Domain\Entity\Template;
use Ivy\Template\Domain\Exception\TemplateException;
use Ivy\Template\Infrastructure\Manager\TemplateManager;
use Ivy\Template\Presentation\Form\TemplateDataForm;

class TemplateController extends PackageController
{
    protected function createEntity(): Entity
    {
        return new Template;
    }

    /**
     * @return class-string<Template>
     */
    protected function getEntityClass(): string
    {
        return Template::class;
    }

    protected function getManagerClass(): string
    {
        return TemplateManager::class;
    }

    protected function getPathConstant(): string
    {
        return 'TEMPLATES_PATH';
    }

    protected function getExceptionClass(): string
    {
        return TemplateException::class;
    }

    protected function getPackageType(): string
    {
        return 'template';
    }

    protected function getDataFormClass(): string
    {
        return TemplateDataForm::class;
    }

    protected function getIndexView(): string
    {
        return 'admin/template.latte';
    }

    protected function getCatalogView(): string
    {
        return 'admin/template.catalog.latte';
    }

    protected function getIndexVariableName(): string
    {
        return 'templates';
    }

    protected function afterUpdate(Entity $entity, mixed $data): void
    {
        if ($entity instanceof Template && isset($data['active']) && $data['active']) {
            TemplateManager::activate($entity);
        } else {
            TemplateManager::init(true);
        }

        new AssetPublisher()->publishTemplate();
    }
}

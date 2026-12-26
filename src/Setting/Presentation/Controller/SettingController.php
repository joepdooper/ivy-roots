<?php

namespace Ivy\Setting\Presentation\Controller;

use Ivy\Setting\Domain\Entity\Setting;
use Ivy\Setting\Presentation\Form\SettingForm;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Base\Form;
use Ivy\Shared\Presentation\Controller\CrudController;

class SettingController extends CrudController
{
    protected function createEntity(): Entity
    {
        return new Setting;
    }

    /**
     * @return class-string<Setting>
     */
    protected function getEntityClass(): string
    {
        return Setting::class;
    }

    protected function createForm(): Form
    {
        return new SettingForm;
    }

    protected function getRequestKey(): string
    {
        return 'setting';
    }

    protected function getIndexRoute(): string
    {
        return 'admin/settings';
    }

    protected function getIndexView(): string
    {
        return 'admin/setting.latte';
    }

    protected function getIndexVariableName(): string
    {
        return 'settings';
    }

    protected function getEntityName(): string
    {
        return 'Setting';
    }

    protected function shouldSkipSyncRow(array $data): bool
    {
        return empty($data['name']) && ! isset($data['id']);
    }
}

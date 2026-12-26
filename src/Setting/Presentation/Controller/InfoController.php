<?php

namespace Ivy\Setting\Presentation\Controller;

use Ivy\Setting\Domain\Entity\Info;
use Ivy\Setting\Presentation\Form\InfoForm;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Base\Form;
use Ivy\Shared\Presentation\Controller\CrudController;

class InfoController extends CrudController
{
    protected function createEntity(): Entity
    {
        return new Info;
    }

    /**
     * @return class-string<Info>
     */
    protected function getEntityClass(): string
    {
        return Info::class;
    }

    protected function createForm(): Form
    {
        return new InfoForm;
    }

    protected function getRequestKey(): string
    {
        return 'info';
    }

    protected function getIndexRoute(): string
    {
        return 'admin/infos';
    }

    protected function getIndexView(): string
    {
        return 'admin/info.latte';
    }

    protected function getIndexVariableName(): string
    {
        return 'infos';
    }

    protected function getEntityName(): string
    {
        return 'Info';
    }
}

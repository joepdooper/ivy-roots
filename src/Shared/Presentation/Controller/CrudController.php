<?php

namespace Ivy\Shared\Presentation\Controller;

use Ivy\Plugin\Domain\Entity\Plugin;
use Ivy\Shared\Base\Controller;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Base\Form;
use Ivy\Template\Presentation\View\View;

/**
 * @property Entity $entity
 * @property Form $form
 */
abstract class CrudController extends Controller
{
    /** @var Entity */
    protected $entity;

    /** @var Form */
    protected $form;

    public function __construct()
    {
        parent::__construct();
        $this->entity = $this->createEntity();
        $this->form = $this->createForm();
    }

    abstract protected function createEntity(): Entity;

    /**
     * @return class-string<Entity>
     */
    abstract protected function getEntityClass(): string;

    abstract protected function createForm(): Form;

    abstract protected function getRequestKey(): string;

    abstract protected function getIndexRoute(): string;

    abstract protected function getIndexView(): string;

    abstract protected function getIndexVariableName(): string;

    abstract protected function getEntityName(): string;

    public function index(?string $identifier = null): void
    {
        $this->entity->authorize('index');

        $pluginId = null;
        if ($identifier !== null) {
            $pluginId = Plugin::where('url', $identifier)->value('id');
        }

        $entityClass = $this->getEntityClass();
        $entities = $entityClass::where('plugin_id', $pluginId)
            ->search($this->request)
            ->sort($this->request, 'id')
            ->pages($this->request)
            ->get();

        View::render($this->getIndexView(), [
            $this->getIndexVariableName() => $entities,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function add(array $data): void
    {
        $entityClass = $this->getEntityClass();
        $entity = new $entityClass;

        $entity->authorize('add');
        $entity->fill($data)->save();

        $this->flashBag->add(
            'success',
            $this->getEntityName().' added successfully.'
        );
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

        $this->flashBag->add(
            'success',
            $this->getEntityName().' updated successfully.'
        );
    }

    public function delete(Entity|int $entity): void
    {
        if (is_int($entity)) {
            $entityClass = $this->getEntityClass();
            $entity = $entityClass::find($entity);
        }

        $entity->authorize('delete');
        $entity->delete();

        $this->flashBag->add(
            'success',
            $this->getEntityName().' deleted successfully.'
        );
    }

    public function sync(): void
    {
        $this->entity->authorize('sync');

        $errors = $old = [];

        foreach ($this->request->request->all($this->getRequestKey()) as $index => $data) {
            if ($this->shouldSkipSyncRow($data)) {
                continue;
            }

            $result = $this->form->validate($data);

            if ($result->valid) {
                if (empty($result->data['id'])) {
                    $this->add($result->data);
                } elseif (isset($data['delete'])) {
                    $this->delete($result->data['id']);
                } else {
                    $this->update($result->data['id'], $result->data);
                }
            } else {
                $errors[$index] = $result->errors;
                $old[$index] = $result->old;
            }
        }

        if (! empty($errors)) {
            $this->flashBag->set('errors', $errors);
            $this->flashBag->set('old', $old);
        }

        $this->redirect($this->getIndexRoute());
    }

    /**
     * Determine whether a sync row should be skipped before validation.
     *
     * @param  array<string, mixed>  $data
     */
    protected function shouldSkipSyncRow(array $data): bool
    {
        return empty($data['name']);
    }
}

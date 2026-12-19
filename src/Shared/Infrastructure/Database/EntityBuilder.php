<?php

namespace Ivy\Shared\Infrastructure\Database;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Domain\Collection\EntityCollection;
use Ivy\Shared\Presentation\Listing\PaginationState;
use Ivy\Shared\Presentation\Listing\SearchState;
use Symfony\Component\HttpFoundation\Request;

/**
 * @template TModel of Model
 *
 * @extends Builder<TModel>
 */
class EntityBuilder extends Builder
{
    protected ?PaginationState $paginationState = null;

    protected ?SearchState $searchState = null;

    public function setPaginationState(PaginationState $state): static
    {
        $this->paginationState = $state;

        return $this;
    }

    public function paginationState(): ?PaginationState
    {
        return $this->paginationState;
    }

    public function setSearchState(SearchState $state): static
    {
        $this->searchState = $state;

        return $this;
    }

    public function searchState(): ?SearchState
    {
        return $this->searchState;
    }

    public function search(Request $request): static
    {
        $model = $this->getModel();

        if ($model instanceof Entity) {
            $model->scopeSearch($this, $request);
        }

        return $this;
    }

    public function sort(
        Request $request,
        string $defaultColumn = 'id',
        string $defaultDirection = 'asc'
    ): static {
        $model = $this->getModel();

        if ($model instanceof Entity) {
            $model->scopeSort($this, $request, $defaultColumn, $defaultDirection);
        }

        return $this;
    }

    public function pages(Request $request): static
    {
        $model = $this->getModel();

        if ($model instanceof Entity) {
            $model->scopePages($this, $request);
        }

        return $this;
    }

    /**
     * @param  array<int, string>  $columns
     * @return EntityCollection<TModel>
     */
    public function get($columns = ['*']): EntityCollection
    {
        /** @var EntityCollection<TModel> $collection */
        $collection = parent::get($columns);

        if ($this->paginationState !== null) {
            $collection->setPaginationState($this->paginationState);
        }

        if ($this->searchState !== null) {
            $collection->setSearchState($this->searchState);
        }

        return $collection;
    }
}

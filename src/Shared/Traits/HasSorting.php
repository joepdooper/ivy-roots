<?php

namespace Ivy\Shared\Traits;

use Illuminate\Container\Container;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Infrastructure\Database\EntityBuilder;
use Ivy\Shared\Infrastructure\Service\SortService;
use Symfony\Component\HttpFoundation\Request;

/** @phpstan-ignore-next-line trait.unused */
trait HasSorting
{
    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     */
    public function scopeSort(
        EntityBuilder $query,
        Request $request,
        string $defaultColumn = 'id',
        string $defaultDirection = 'asc'
    ): EntityBuilder {
        $columns = static::$sortable;

        return Container::getInstance()->get(SortService::class)->apply(
            $query,
            $request,
            $columns,
            $defaultColumn,
            $defaultDirection
        );
    }
}

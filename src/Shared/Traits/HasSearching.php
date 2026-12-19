<?php

namespace Ivy\Shared\Traits;

use Illuminate\Container\Container;
use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Infrastructure\Database\EntityBuilder;
use Ivy\Shared\Infrastructure\Service\SearchService;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\Request;

/** @phpstan-ignore-next-line trait.unused */
trait HasSearching
{
    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     *
     * @throws CircularDependencyException
     * @throws EntryNotFoundException
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    public function scopeSearch(
        EntityBuilder $query,
        Request $request,
    ): EntityBuilder {
        $columns = static::$searchable;

        return Container::getInstance()->get(SearchService::class)->apply($query, $request, $columns);
    }
}

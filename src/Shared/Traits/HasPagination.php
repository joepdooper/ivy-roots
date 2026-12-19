<?php

namespace Ivy\Shared\Traits;

use Illuminate\Container\Container;
use Illuminate\Container\EntryNotFoundException;
use Illuminate\Contracts\Container\CircularDependencyException;
use Ivy\Shared\Base\Entity;
use Ivy\Shared\Infrastructure\Database\EntityBuilder;
use Ivy\Shared\Infrastructure\Service\PaginationService;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\Request;

/** @phpstan-ignore-next-line trait.unused */
trait HasPagination
{
    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     *
     * @throws CircularDependencyException
     * @throws NotFoundExceptionInterface
     * @throws EntryNotFoundException
     * @throws ContainerExceptionInterface
     */
    public function scopePages(
        EntityBuilder $query,
        Request $request,
    ): EntityBuilder {
        return Container::getInstance()->get(PaginationService::class)->apply($query, $request);
    }
}

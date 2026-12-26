<?php

namespace Ivy\Shared\Base;

use Illuminate\Database\Eloquent\Model;
use Ivy\Shared\Domain\Collection\EntityCollection;
use Ivy\Shared\Infrastructure\Database\EntityBuilder;
use Symfony\Component\HttpFoundation\Request;

/**
 * @method static static where(string $column, mixed $value = null)
 * @method static static whereIn(string $column, array<int, mixed> $values)
 * @method static static select(string ...$columns)
 * @method static static find(int $id)
 * @method static static first()
 * @method static static pluck(string $column, ?string $key = null)
 * @method static static value(string $column)
 * @method static static create(array<string, mixed> $attributes)
 * @method static static handle(Entity $entity, bool $bool)
 *
 * @property ?string $latest_version
 * @property ?string $latest_version_channel
 *
 * @method static EntityBuilder<static> orderByRaw(string $expression)
 * @method static EntityBuilder<static> search(Request $request)
 * @method static EntityBuilder<static> sort(Request $request, string $defaultColumn = 'id', string $defaultDirection = 'asc')
 * @method static EntityBuilder<static> pages(Request $request)
 * @method static static firstOrCreate(array<string, mixed> $attributes, array<string, mixed> $values = [])
 * @method static static get()
 * @method static EntityCollection<static> all()
 * @method void authorize(string $action)
 * @method bool policy(string $action)
 *
 * @property int $id
 */
abstract class Entity extends Model
{
    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     */
    public function scopeSearch(EntityBuilder $query, Request $request): EntityBuilder
    {
        return $query;
    }

    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     */
    public function scopeSort(EntityBuilder $query, Request $request, string $defaultColumn = 'id', string $defaultDirection = 'asc'): EntityBuilder
    {
        return $query;
    }

    /**
     * @param  EntityBuilder<Entity>  $query
     * @return EntityBuilder<Entity>
     */
    public function scopePages(EntityBuilder $query, Request $request): EntityBuilder
    {
        return $query;
    }

    /**
     * @param  mixed  $query
     * @return EntityBuilder<Model>
     */
    public function newEloquentBuilder($query): EntityBuilder
    {
        return new EntityBuilder($query);
    }

    /**
     * @param  array<int|string, static>  $models
     * @return EntityCollection<static>
     */
    public function newCollection(array $models = []): EntityCollection
    {
        /** @var array<int, static> $modelsIntKeys */
        $modelsIntKeys = array_values($models);

        /** @var EntityCollection<static> $collection */
        $collection = new EntityCollection($modelsIntKeys);

        if (
            method_exists(static::class, 'paginationState') &&
            static::paginationState()
        ) {
            $collection->setPaginationState(static::paginationState());
        }

        if (
            method_exists(static::class, 'searchState') &&
            static::searchState()
        ) {
            $collection->setSearchState(static::searchState());
        }

        return $collection;
    }
}

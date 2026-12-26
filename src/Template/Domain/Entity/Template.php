<?php

namespace Ivy\Template\Domain\Entity;

use Ivy\Shared\Base\Entity;
use Ivy\Shared\Domain\Enum\Status;
use Ivy\Shared\Traits\HasPagination;
use Ivy\Shared\Traits\HasPolicies;
use Ivy\Shared\Traits\HasSearching;
use Ivy\Shared\Traits\HasSorting;
use Ivy\Shared\Traits\Stash;

/**
 * @property int $id
 * @property string $name
 * @property string $package
 * @property string $interface
 * @property string $version
 * @property string $version_channel
 * @property string $description
 * @property string $type
 * @property string $url
 * @property Status $status
 * @property bool $active
 * @property int $attempts
 */
class Template extends Entity
{
    use HasPagination, HasPolicies, HasSearching, HasSorting, Stash;

    protected $fillable = [
        'name',
        'package',
        'interface',
        'version',
        'version_channel',
        'description',
        'type',
        'url',
        'status',
        'active',
        'attempts',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'status' => Status::class,
        'attempts' => 'integer',
    ];

    /** @var array<int, string> */
    protected static array $sortable = [
        'name',
        'package',
        'type',
    ];

    /** @var array<int, string> */
    protected static array $searchable = [
        'name',
        'package',
        'type',
    ];
}

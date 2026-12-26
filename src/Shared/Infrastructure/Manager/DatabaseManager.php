<?php

namespace Ivy\Shared\Infrastructure\Manager;

use Illuminate\Container\Container;
use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Connection;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Builder;
use Illuminate\Events\Dispatcher;

class DatabaseManager
{
    private Capsule $capsule;

    private bool $schemaEnsured = false;

    public function __construct()
    {
        $this->capsule = new Capsule;
    }

    /**
     * @param  array<string, mixed>  $config
     */
    public function addConnection(array $config, string $name = 'default'): void
    {
        $this->capsule->addConnection($config, $name);
        $this->capsule->getDatabaseManager()->setDefaultConnection($name);
    }

    public function boot(): void
    {
        $this->capsule->setEventDispatcher(new Dispatcher(new Container));
        $this->capsule->setAsGlobal();
        $this->capsule->bootEloquent();

        $this->ensureSchema();
    }

    public function getConnection(?string $name = null): Connection
    {
        return $this->capsule->getConnection($name);
    }

    public function schema(?string $name = null): Builder
    {
        return $this->getConnection($name)->getSchemaBuilder();
    }

    /**
     * Ensure required table columns exist (no migration system in this project).
     */
    private function ensureSchema(): void
    {
        if ($this->schemaEnsured) {
            return;
        }

        $schema = $this->schema();

        foreach (['plugins', 'templates'] as $table) {
            if (! $schema->hasTable($table)) {
                continue;
            }

            if (! $schema->hasColumn($table, 'attempts')) {
                $schema->table($table, function (Blueprint $table) {
                    $table->unsignedInteger('attempts')->default(0);
                });
            }
        }

        $this->schemaEnsured = true;
    }
}

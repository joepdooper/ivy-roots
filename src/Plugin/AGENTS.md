# Plugin Module

Purpose: Plugin behavior, entity structure, and security.

Components:
- Plugin entity: Shared\Base\Entity with HasPagination, HasPolicies, HasSearching, HasSorting
- PluginInterface: register(), install(), uninstall()
- PluginPolicy: Authorization for plugin operations
- PluginManager: Install/uninstall with entity policy authorization
- PluginInfoLoader: Reads plugin-local composer.json via PluginService
- PluginService: Path validation and JSON/dependency helpers

Entity: $fillable, $casts, $sortable, $searchable allowlists at model level.

Security: Treat all plugin metadata, filenames, inputs as untrusted. PluginService enforces real-path containment. Install/uninstall requires entity policy authorization.

Practices: Verify active execution paths. Preserve interface/implementation distinction. No duplicate abstractions.

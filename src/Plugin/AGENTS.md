## Plugin Module - AGENTS.md

### Purpose
- Defines rules for plugin behavior, entity structure, and security

### Key Components
- Plugin entity: Eloquent model extending Shared\Base\Entity with pagination, policy, search, and sort traits
- PluginInterface: Defines register(), install(), and uninstall() methods
- PluginPolicy: Authorization policy for plugin operations
- PluginManager: Handles plugin installation and uninstallation with entity policy authorization
- PluginInfoLoader: Reads plugin-local composer.json via PluginService
- PluginService: Path validation and JSON/dependency helpers

### Entity Structure
- Plugin entity uses $fillable with explicit mass-assignment fields
- $searchable and $sortable allowlists are explicit and model-level
- HasPolicies trait enables policy-based authorization

### Security Rules
- All plugin metadata, filenames, and inputs are treated as untrusted
- PluginService maintains real-path containment checks
- Plugin installation/uninstallation requires authorization through entity policy
- No commented-out logic should be assumed as active behavior

### Development Practices
- Changes to plugin behavior must verify active execution paths
- Preserve the distinction between plugin interface and implementation
- Avoid introducing new abstractions when existing managers, services, or contracts already own the behavior
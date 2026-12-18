## Setting Module - AGENTS.md

### Purpose
- Defines rules for setting behavior, entity structure, and security

### Key Components
- Setting and Info entities: Eloquent models using Shared\Base\Entity with stashing and policy support
- SettingInterface: Defines setting handler contract
- SettingHandler: Handler interface with handle(setting:, bool:) signature
- SettingRegistry: Normalizes setting names and merges definitions
- SettingPolicy: Authorization policy for setting operations

### Entity Structure
- Setting and Info entities use $fillable with explicit mass-assignment fields
- $searchable and $sortable allowlists are explicit and model-level
- SettingRegistry normalizes human-readable names to lowercase underscore keys
- Setting::booted() listens to updated events and instantiates handlers

### Security Rules
- All setting names, values, and inputs are treated as untrusted
- Default-setting deletion is restricted by corresponding policy
- No commented-out logic should be assumed as active behavior
- All inputs are validated through dedicated form classes

### Development Practices
- Changes to setting behavior must verify active execution paths
- Preserve the distinction between setting handler contract and implementation
- Avoid introducing new abstractions when existing managers, services, or contracts already own the behavior
# Setting Module

Purpose: Setting behavior, entity structure, and security.

Components:
- Setting and Info entities: Shared\Base\Entity with stashing and policy
- SettingInterface: Setting handler contract
- SettingHandler: handle(setting:, bool:) signature
- SettingRegistry: Normalizes and merges setting definitions
- SettingPolicy: Authorization for setting operations

Entity: $fillable, $searchable, $sortable allowlists. Setting::booted() listens to update events.

Security: Treat all setting names, values, inputs as untrusted. Default-setting deletion restricted by policy. Validate through dedicated form classes.

Practices: Verify active execution paths. Preserve handler contract/implementation distinction. No duplicate abstractions.

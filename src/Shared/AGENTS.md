## Shared Module - AGENTS.md

### Purpose
- Defines rules for shared components, base classes, and development practices

### Key Components
- Shared\Base\Entity: Extends Eloquent Model with EntityBuilder and EntityCollection
- Shared\Base\Controller: Resolves Symfony Request, creates AuthService, and Redirector
- Shared\Base\Form: Combines defaultRules() with subclass rules and returns ValidationResult
- Shared\Base\Policy: Exposes authentication and role-check helpers
- HasPolicies: Resolves policy classes by naming convention
- HasPagination, HasSearching, HasSorting: Eloquent local scopes with service dependencies

### Base Classes and Traits
- All Eloquent entities extend Shared\Base\Entity
- EntityBuilder replaces Eloquent builder with custom behavior
- HasPolicies enables policy-based authorization through entity policy classes
- Search/sort columns are model-level allowlists with explicit $searchable and $sortable

### Security Rules
- All request values, plugin metadata, package names, filenames, and external responses are treated as untrusted
- All inputs are validated through dedicated form classes
- CSRF handling and request normalization are preserved in middleware pipeline
- Output escaping follows template engine conventions

### Development Practices
- Changes to shared components must verify active execution paths
- Preserve existing layer boundaries and naming conventions
- Avoid introducing new abstractions when existing managers, services, or contracts already own the behavior
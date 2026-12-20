# Shared Module

Purpose: Shared components, base classes, and development practices.

Components:
- Shared\Base\Entity: Eloquent Model with EntityBuilder and EntityCollection
- Shared\Base\Controller: Resolves Symfony Request, AuthService, Redirector
- Shared\Base\Form: defaultRules() + subclass rules, returns ValidationResult
- Shared\Base\Policy: Authentication and role-check helpers
- HasPolicies: Resolves policy classes by naming convention
- HasPagination, HasSearching, HasSorting: Eloquent local scopes

Entities extend Shared\Base\Entity. Search/sort columns are model-level allowlists.

Security: Treat all request values, metadata, package names, filenames, external responses as untrusted. Validate through form classes. CSRF and request normalization preserved in middleware.

Practices: Verify active execution paths. Preserve layer boundaries and naming conventions. No duplicate abstractions.

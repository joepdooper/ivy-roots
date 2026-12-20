# Template Module

Purpose: Template behavior, entity structure, and security.

Components:
- Template entity: Shared\Base\Entity with policy support
- TemplatePolicy: Authorization for template operations
- TemplateManager: Selects active base/sub templates with precedence rules; activate() deactivates same-type templates
- AssetManager: Tracks CSS, JS, module assets
- AssetPublisher: Copies template dist/ output to public directory
- ViewEngineInterface: Template engine contract
- LatteEngine, BladeEngine: Implemented view engines

Entity: $fillable, $searchable, $sortable allowlists. Sub-template precedence for file resolution.

Security: Treat all template metadata, filenames, inputs as untrusted. Validate asset paths through template manager precedence rules.

Practices: Verify active execution paths. Preserve view engine/rendering distinction. No duplicate abstractions.

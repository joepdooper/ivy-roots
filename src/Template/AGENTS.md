## Template Module - AGENTS.md

### Purpose
- Defines rules for template behavior, entity structure, and security

### Key Components
- Template entity: Eloquent model extending Shared\Base\Entity with policy support
- TemplatePolicy: Authorization policy for template operations
- TemplateManager: Selects active base and sub templates with precedence rules
- AssetManager: Tracks CSS, JS, and module assets
- AssetPublisher: Copies template dist/ output to public directory
- ViewEngineInterface: Defines template engine contract
- LatteEngine and BladeEngine: Implemented view engines with Ivy-specific extensions

### Entity Structure
- Template entity uses $fillable with explicit mass-assignment fields
- $searchable and $sortable allowlists are explicit and model-level
- TemplateManager resolves template files with sub-template precedence

### Security Rules
- All template metadata, filenames, and inputs are treated as untrusted
- Asset paths are validated through template manager precedence rules
- In development, URLs use VITE_FRONTEND_HOST and VITE_PORT
- In production, minified assets are resolved when settings are enabled
- No commented-out logic should be assumed as active behavior

### Development Practices
- Changes to template behavior must verify active execution paths
- Preserve the distinction between view engines and template rendering
- Avoid introducing new abstractions when existing managers, services, or contracts already own the behavior
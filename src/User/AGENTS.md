## User Module - AGENTS.md

### Purpose
- Defines rules for user authentication, entity structure, and security

### Key Components
- User and Profile entities: Eloquent models with role-based access
- AuthService: Bridges Delight Auth to Eloquent User and Profile entities
- UserPolicy: Authorization policy for user operations
- Role checks: Editor, admin, and super-admin roles
- Custom validation rules: Implemented in form classes

### Entity Structure
- User and Profile entities use $fillable with explicit mass-assignment fields
- Role checks are implemented through AuthService
- All user input is validated through dedicated form classes

### Security Rules
- All request values and user inputs are treated as untrusted
- Authentication is provided by Delight Auth with PDO connection
- Entity policies extend Shared\Base\Policy with role-based authorization
- No commented-out logic should be assumed as active behavior
- Preserve the distinction between Delight Auth operations and Eloquent persistence

### Development Practices
- Changes to user authentication must verify active execution paths
- Preserve existing layer boundaries and naming conventions
- Avoid introducing new abstractions when existing managers, services, or contracts already own the behavior
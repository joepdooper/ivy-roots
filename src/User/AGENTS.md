# User Module

Purpose: User authentication, entity structure, and security.

Components:
- User and Profile entities: Eloquent models with role-based access
- AuthService: Bridges Delight Auth to Eloquent User and Profile entities
- UserPolicy: Authorization for user operations
- Roles: Editor, admin, super-admin

Entity: $fillable mass-assignment fields. Role checks via AuthService. Input validated through form classes.

Security: Treat all request values and user inputs as untrusted. Authentication via Delight Auth with PDO. Entity policies extend Shared\Base\Policy with role-based authorization.

Practices: Verify active execution paths. Preserve layer boundaries and naming conventions. Preserve Delight Auth/Eloquent persistence distinction. No duplicate abstractions.

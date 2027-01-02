# SkinShelf Database Design

## Database Overview

SkinShelf uses MySQL and Laravel Eloquent ORM.
The application consists of six main database entities.

## Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ SHELF_ITEMS : owns
    USERS ||--o{ ROUTINES : creates
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ SHELF_ITEMS : referenced_by
    ROUTINES ||--o{ ROUTINE_ITEMS : contains
    SHELF_ITEMS ||--o{ ROUTINE_ITEMS : included_in
```

## Entities

| Table | Purpose |
|---|---|
| users | Stores admin and member accounts |
| categories | Organises skincare products |
| products | Stores product catalogue information |
| shelf_items | Stores members' personal products and dates |
| routines | Stores morning and evening routines |
| routine_items | Connects routines to shelf items and defines their order |

## Database Integrity

- Category names and product barcodes are unique.
- Users receive the member role by default.
- Categories containing products cannot be deleted.
- Products referenced by shelf items cannot be deleted.
- Deleting a routine removes its routine items.
- Duplicate products and step positions within a routine are prevented.
- Foreign keys maintain relationships between records.

## Security Considerations

Ownership and role-based access restrictions will be enforced through
application-level authorization and validation.

## Testing

MySQL migrations have been executed successfully.

Automated tests use an isolated in-memory SQLite database to verify
default roles, Eloquent relationships, deletion constraints and routine ordering.
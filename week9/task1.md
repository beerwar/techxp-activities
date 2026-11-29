System: a student organization: its members, its events, and who registered for what.

```mermaid
erDiagram
    org_students ||--o{ org_registrations : has
    org_events ||--o{ org_registrations : receives

    org_students {
        INT_UNSIGNED id PK
        VARCHAR_100 full_name
        VARCHAR_150 email UK
    }

    org_events {
        INT_UNSIGNED id PK
        VARCHAR_100 event_name
        DATE event_date
    }

    org_registrations {
        INT_UNSIGNED id PK
        INT_UNSIGNED student_id FK
        INT_UNSIGNED event_id FK
        DATE registration_date
    }
```

Relationships

- One-to-many: one student has many registrations; one event has many registrations.
- Many-to-many: students and events, resolved by the junction table `org_registrations`.
- `UNIQUE (student_id, event_id)` stops a student registering twice for the same event.

Foreign keys and ON DELETE policies

| Foreign key                       | Policy            | Why             |
|---                                |---                |---              |
| `student_id` ->                   `org_students.id`   | `RESTRICT`      | A student with registrations must not be deleted silently. Remove the registrations first, on purpose. 
| `event_id` ->                     `org_events.id`     | `CASCADE`       | If an event is cancelled and deleted, its registrations have no meaning, so they go with it. |

Why these keys

- Surrogate `id` primary keys, because emails change.
- `email` is `UNIQUE`, so the no-duplicates rule is kept without making email the key.

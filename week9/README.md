Week 9 Lesson 1 - Task 1:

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

Week 9 Lesson 1 - Task 2:

//#1062 - Duplicate entry 'agaw@gmail.com' for key 'email'

//#1452 - Cannot add or update a child row: a foreign key constraint fails (`wst_week9`.`org_registrations`, CONSTRAINT `org_registrations_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `org_students` (`id`))

//#1406 - Data too long for column 'full_name' at row 1

Week 9 Lesson 1 - Task 3: 

Problems in the bad table

1NF (one value per cell, no repeating groups)
- `customer_tel` holds two numbers in one cell (`09000000001, 09000000002`).
- `items` holds several products and quantities in one cell (`Coke x2, Bread x1, Load x1`).
- Fix: phone numbers go in `norm_customer_phones`; order lines go in `norm_order_items`, one row per order per product.

Missing primary key
- `bad_orders` has no primary key, so nothing stops the same `order_id` being inserted twice.
- Fix: every normalized table has one. `norm_order_items` uses the composite key `(order_id, product_id)`.

2NF (no partial dependency on a composite key)
- `bad_orders` has no composite key, so 2NF is not violated in that table.
- It matters once `norm_order_items` is keyed by `(order_id, product_id)`: `quantity` depends on both columns, so it belongs there. The product name depends only on `product_id`, so it lives in `norm_products`.

3NF (no non-key column depends on another non-key column)
- `customer_tel` is a fact about the customer, not the order -> `norm_customers` / `norm_customer_phones`.
- `supplier_tel` is a fact about the supplier -> `norm_suppliers`.
- `bad_orders` gives one supplier per order (order 4 uses MaUlanNa even though it contains Bread, which BenLuga supplies in orders 1 and 2), so `supplier_id` sits on `norm_orders`, not on the product. Putting it on the product would have changed order 4's data.

Normalized schema

`norm_customers` 1-to-many `norm_customer_phones`
`norm_customers` 1-to-many `norm_orders`; `norm_suppliers` 1-to-many `norm_orders`;
`norm_orders` 1-to-many `norm_order_items` many-to-1 `norm_products`

The query the bad table could not answer

```sql
SELECT p.product_name, SUM(oi.quantity) AS units_sold
FROM   norm_order_items oi
JOIN   norm_products p ON p.product_id = oi.product_id
GROUP BY p.product_id, p.product_name
ORDER BY units_sold DESC;
```

Result: Milk 5, Bread 4, Coke 3, Load 1.

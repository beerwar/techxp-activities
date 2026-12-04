Week 12 Lesson 1 - Task 1:

Created two GET endpoints using the existing Week 10 database (wst_week9.students).

| Endpoint | Status | Content-Type | Result |
|---|---|---|---|
| api/students.php | 200 | application/json | JSON array of 9 students |
| api/student.php?id=1 | 200 | application/json | Agaw, id 1 |
| api/student.php?id=99999 | 404 | application/json | {"error":"Student not found"} |

Verified the responses through browser Network events and parsed the raw JSON. Both endpoints set Content-Type before output. The single-student endpoint uses a prepared statement for the id. Unsupported methods return 405; database errors return 500 with a JSON error instead of internal details.

The API is restricted to local requests for this exercise. The separate database account wst_week12 currently reports SELECT on wst_week9.students. Its password is in the ignored local config.php, not the repository.

Database setup note: MariaDB privilege tables mysql.db and mysql.tables_priv were initially corrupt. After backing up the application databases, both tables were repaired, and the required coursework grants were restored. CHECK TABLE returned OK for both. The Week 10 page and Week 12 API returned HTTP 200 after FLUSH PRIVILEGES. A server restart was not tested. No previous coursework files or student records were modified.


Week 12 Lesson 1 - Task 2:

Created app.html to fetch api/students.php using async/await. The page checks res.ok, displays a loading message, disables Refresh while loading, and shows a friendly message in catch. Each student is rendered with textContent, not innerHTML.

Inserted one test student using SQL through the local MariaDB command line:

```sql
INSERT INTO wst_week9.students (full_name, email, year_level)
VALUES ('<b>Test</b>', 'week12-test@example.invalid', 3);
```

The new record has id 11. The list displayed the literal text <b>Test</b> — week12-test@example.invalid. Browser inspection confirmed zero b elements inside the list. There were 10 records before and after refreshing, with no duplicates.

| Test | Actual result |
|---|---|
| Normal fetch | HTTP 200, 10 students loaded |
| Loading state | Loading students..., Refresh disabled |
| HTML tag test | Tags displayed as text, no bold element |
| MySQL stopped | HTTP 500 JSON, Could not load students. Please try again. |
| MySQL restarted | HTTP 200, 10 students loaded again |

The first restart returned a successful API response but then MySQL stopped unexpectedly during a follow-up check. A second restart restored service. Subsequent CHECK TABLE results for mysql.db, mysql.tables_priv, and wst_week9.students were all OK. Week 10, Week 12, and local phpMyAdmin responded normally. Existing student records were preserved; only the test record was added.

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

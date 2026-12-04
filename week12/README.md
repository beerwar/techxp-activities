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


Week 12 Lesson 1 - Task 3:

Added the POST branch to api/students.php and an Add Student form to app.html. The form sends JSON using fetch and JSON.stringify. PHP reads php://input, validates the name, email and year level, uses a prepared INSERT and returns the created record with HTTP 201.

The local wst_week12 account has SELECT and INSERT access to wst_week9.students only.

| Test | Actual result |
|---|---|
| Create from app.html | 201 Created, Lugaw added, id 12 |
| POST without name | 400, {"error":"Name is required and must be at most 120 characters."} |
| Duplicate email | 409, {"error":"Email already exists."} |
| Deliberate PHP warning in GET | Warning appeared in the response and JSON.parse failed |
| After removing the warning | 200, valid JSON with 11 students |

Created record: {"id":12,"full_name":"Lugaw","email":"week12-create@example.invalid"}

Duplicate emails are handled using SQLSTATE 23000 and driver code 1062. Prepared statements are still necessary because any HTTP client can send input directly to an endpoint, not just our own JavaScript. They separate data from SQL commands.

The warning test was performed on the isolated local copy of the actual endpoint. The original source was restored, and display_errors is disabled in the finished endpoint so PHP error details stay in the logs. The completed code was then moved to week12 after Task 2 was committed. Local access remains restricted; no public write endpoint was deployed.

Evidence: images/Student Created.png


Week 12 Lesson 2 - Task 1:

My API uses the api_keys table in wst_week9 with a foreign key to users.id, a unique 32-character api_key, label, created_at, last_used and revoked_at. The key belongs to my existing Beerwar account (user id 1) and was generated using bin2hex(random_bytes(16)). The raw key is stored privately outside the repository and web root. The local lab stores the key in the database as plaintext; a production system should store a hash instead and use HTTPS.

Both of my endpoints now require api/guard.php before accessing student data. The guard checks the Authorization: Bearer header, looks up the key with a prepared statement and requires revoked_at IS NULL. Missing, malformed and incorrect keys all receive the same 401 response, followed by exit.

| Endpoint | No key | Wrong key | Valid key |
|---|---|---|---|
| api/students.php | 401 | 401 | 200, 11 students |
| api/student.php?id=1 | 401 | 401 | 200, Agaw |

Actual response body for the rejected requests:

```json
{"error":"Invalid API key","code":"unauthorized"}
```

No student records were returned with any 401 response. POST without a key also returned 401; authenticated POST without a name returned 400. An authenticated request for id 99999 still returned 404.

My app accepts a key entered into a password field and sends it in the Authorization header for GET and POST. The key is not hard-coded or saved by the application. Browser testing confirmed that the list is empty without a key and shows all 11 students with a valid key.

Evidence: images/API Key Required.png and images/Authenticated Students.png (key masked).

The database account was granted SELECT on api_keys only, in addition to its existing SELECT and INSERT on students. This is a localhost-only exercise; no live TechXP deployment was made.

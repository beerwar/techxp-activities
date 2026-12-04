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


Week 12 Lesson 2 - Task 2:

My students API now returns paginated results using page and per_page. LIMIT and OFFSET are bound as integers, with ORDER BY id for a consistent row order. The response includes data, page, per_page, total and total_pages. My app has Previous and Next buttons and a page-size selector.

The offset is calculated as (page - 1) * per_page. The page size is clamped from 1 to 100.

Pagination test with 105 students (including temporary test records):

| Request | Rows returned | First / last ID | Total pages |
|---|---:|---|---:|
| page=1&per_page=20 | 20 | 1 / 22 | 6 |
| page=2&per_page=20 | 20 | 23 / 42 | 6 |
| page=3&per_page=20 | 20 | 43 / 62 | 6 |
| page=1&per_page=999999 | 100 | - | 2 |
| page=2&per_page=999999 | 5 | - | 2 |

All responses returned HTTP 200. The first three pages contained 60 different IDs. Requesting 999999 rows returned only 100, with total still equal to 105. The second clamped page returned the other 5 rows. Requesting page=0 and per_page=0 returned page 1 with 1 row.

Removing ORDER BY for the test did not produce duplicate IDs between pages 1 and 2. That does not guarantee consistent order for future requests, so ORDER BY id was restored.

After removing 90 temporary test records, my local database has 15 students, including four added pagination test students. With 5 students per page:

| Page | Student IDs |
|---|---|
| 1 | 1, 2, 3, 4, 5 |
| 2 | 6, 7, 8, 10, 11 |
| 3 | 12, 14, 15, 16, 17 |

The app displays Page 1 of 3, Page 2 of 3 and Page 3 of 3, with no repeats. The Next button is disabled on the last page. The API key guard still applies.

Evidence: images/Pagination Page 1.png, images/Pagination Page 2.png and images/Pagination Page 3.png.


Week 12 Lesson 2 - Task 3:

My live messages page uses the existing API key guard. The messages endpoint accepts since, fetches only rows with a higher ID, and returns data and latest. The query uses a prepared statement, ORDER BY id ASC and a limit of 100 rows per response.

Database setup in wst_week9:

```sql
CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  message VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

GRANT SELECT ON wst_week9.messages TO 'wst_week12'@'localhost';
```

My messages.html page sends one request every 5000 milliseconds while polling is enabled and the tab is visible. It appends new messages using textContent and updates since to the latest returned ID. An in-progress request prevents overlapping polls. A failed request keeps the existing messages and allows the next tick to retry.

| Test | Actual result |
|---|---|
| Request without API key | HTTP 401, JSON error |
| Initial polling interval | 4992 ms, then 4988 ms in a repeat test |
| No new rows | {"data":[],"latest":2}, 22 bytes |
| Hidden tab for 6.2 seconds | Zero additional polling requests |
| New message from phpMyAdmin | ID 3 appeared without reloading; literal b tags displayed as text |
| Timing retest | ID 4 appeared 4174 ms after SQL form submission, 3801 ms after the row was observed in the database |
| MySQL stopped | HTTP 500, existing 3 messages retained; friendly retry message |
| MySQL restarted | Polling resumed on the same page, with no duplicate messages |

The first successful phpMyAdmin insert took 7596 ms from form submission to display, including SQL form processing. The second test measured the time from the new row being visible in the database as well, and the message appeared within five seconds.

Example SQL used to add a message through phpMyAdmin:

```sql
INSERT INTO messages (message) VALUES ('Kulit: Live polling confirmed.');
```

The page starts at since=0 and advances the cursor as messages arrive. It does not reload the whole list on every poll. Switching away from the tab pauses requests; returning allows polling to resume. After the database restart, the privilege tables, students table and messages table all passed CHECK TABLE. My previous student records remain intact.

Evidence: images/Live Message Received.png, images/Polling MySQL Stopped.png, images/Polling Recovered.png and images/Polling New Message Timing.png.

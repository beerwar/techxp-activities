Week 14 Lesson 1 - Task 3: Build the Same Chart Twice Challenge

Canvas faults

| Change | What happened in Edge |
|---|---|
| Removed the triangle's `beginPath()` | The gold circle turned green when the triangle was filled. Both shapes were still in the same path. Restoring the line kept the circle gold. |
| Removed the canvas width and height attributes and set the size to 280 by 220 in CSS | The drawing surface fell back to 300 by 150. The circle appeared as a tall oval, about 30 px wide and 47 px high. Restoring the attributes made it round again. |

Recommendation

I would use SVG for a dashboard with twelve bars. Each bar can change colour on hover and report its value when clicked. With only twelve bars, keeping a separate element for each one is manageable. I would use Canvas for a live visualiser with ten thousand points. It can redraw the points on one surface each frame, and I would only need individual elements if users had to interact with each point.

Week 14 Lesson 2 - Task 1: The Same Request, Twice Core

| Card 6 check | vague.php | specific.php |
|---|---|---|
| SQL | Prepared LIMIT and OFFSET | Both queries prepared |
| Output escaping | Uses htmlspecialchars() | Returns data; caller must escape |
| Passwords | N/A | N/A |
| Access checks | No guard | Checks authorization |
| Error leakage | No error handling | Requires exception mode |
| Uploads | N/A | N/A |
| CORS | N/A | N/A |
| Secrets | Uses root with an empty password | Uses existing PDO |
| Data minimisation | Includes email | Only needed columns |

Other differences:

- Vague: assumes the school database and name column, outputs HTML, and uses 10 rows per page.

- Specific: uses the correct full_name and year_level columns, strict types, a reusable function, page sizes of 1-50, and pagination metadata.

The main security defect is missing access control in the vague version. Both versions use bound parameters, so I did not find an obvious SQL injection issue.

Both files passed PHP syntax checks. No database tests were performed for Task 1.

Week 14 Lesson 2 - Task 2: Break It, Then Fix It Properly Core

Defect: Missing access control.

Attack input: GET /week14/lesson2/vague.php?page=1 without a login or session cookie.

Wrong result: HTTP 200 returned all three synthetic students (Beluga, Beerwar and Agaw) and their emails.


Fixed result: HTTP 403 - Access denied. Please log in. No student records returned.

Explanation:

The session check blocks users who are not logged in. It returns HTTP 403, and exit stops the code before the database query preventing unauthorized access to student records.


Week 14 Lesson 2 - Task 3: Hunt a Hallucination Challenge

| Name | Official documentation | Result |
|---|---|---|
| `PDO` | [Class](https://www.php.net/manual/en/class.pdo.php) | Exists |
| `PDO::query()` | [Method](https://www.php.net/manual/en/pdo.query.php) | Exists |
| `PDOStatement::fetchAll()` | [Method](https://www.php.net/manual/en/pdostatement.fetchall.php) | Exists |
| `PDO::FETCH_GROUP` | [Fetch mode](https://www.php.net/manual/en/pdo.constants.fetch-modes.php#pdo.constants.fetch-group) | Exists |
| `PDO::FETCH_COLUMN` | [Fetch mode](https://www.php.net/manual/en/pdo.constants.fetch-modes.php#pdo.constants.fetch-column) | Exists |
| `print_r()` | [Function](https://www.php.net/manual/en/function.print-r.php) | Exists |

No hallucinations found. All six names exist, and both fetch modes can be used together. `getStudentsByYearLevel()` is a custom function.

The error was a missing `$pdo` connection. Added a connection and temporary sample data. The test returned HTTP 200.

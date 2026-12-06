Week 15 Lesson 1 - Task 1

Before the fix, the search returned all 15 students because the input was directly added to the SQL query. After using a prepared statement, the same input returned 0 results because it was treated as data, not SQL code.

Week 15 Lesson 1 - Task 2

The form still worked with JavaScript disabled. Changing the category to High using DevTools was rejected by the server, and no record was added to the database.

Week 15 Lesson 1 - Task 3

The form accepts JPEG and PNG files up to 2 MB. The PHP file renamed to JPG was rejected, while the PNG with a path-like filename was saved with a random name. The files are stored outside htdocs and cannot be opened through a URL.

Checking the real file type prevents fake images, random names prevent overwriting files, and the size limit prevents large uploads. Rejected uploads and invalid categories did not add any records or files. Feedback without an attachment still worked.

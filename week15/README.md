Week 15 Lesson 1 - Task 1

Before the fix, the search returned all 15 students because the input was directly added to the SQL query. After using a prepared statement, the same input returned 0 results because it was treated as data, not SQL code.

Week 15 Lesson 1 - Task 2

The form still worked with JavaScript disabled. Changing the category to High using DevTools was rejected by the server, and no record was added to the database.
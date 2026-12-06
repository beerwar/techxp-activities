Week 15 Lesson 1 - Task 1

Before the fix, the search returned all 15 students because the input was directly added to the SQL query. After using a prepared statement, the same input returned 0 results because it was treated as data, not SQL code.

Week 15 Lesson 1 - Task 2

The form still worked with JavaScript disabled. Changing the category to High using DevTools was rejected by the server, and no record was added to the database.

Week 15 Lesson 1 - Task 3

The form accepts JPEG and PNG files up to 2 MB. The PHP file renamed to JPG was rejected, while the PNG with a path-like filename was saved with a random name. The files are stored outside htdocs and cannot be opened through a URL.

Checking the real file type prevents fake images, random names prevent overwriting files, and the size limit prevents large uploads. Rejected uploads and invalid categories did not add any records or files. Feedback without an attachment still worked.

Week 15 Lesson 2 - Task 1

My comment was saved in the database with its original HTML tags and quotes. With `htmlspecialchars()` on the output, the tags appeared as plain text and the script did not run. In View Source, I could see `&lt;` and `&gt;` instead of the actual tags.

[Rendered page](lesson2/images/comments-literal-text.jpg) | [View Source](lesson2/images/comments-view-source.jpg)

Stored XSS is more dangerous because the unsafe comment stays in the database and can affect anyone who opens the page. Reflected XSS only affects the response to a request containing the unsafe input.

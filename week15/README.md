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

Week 15 Lesson 2 - Task 2

I tested all four Card 7 inputs on localhost and checked the results in Edge and View Source.

| Destination | Correct escape | View Source evidence |
|---|---|---|
| Paragraph | `htmlspecialchars()` | The HTML tags became `&lt;b&gt;bold&lt;/b&gt;` and appeared as plain text. [Source](lesson2/images/destinations-card7-paragraph-source.jpg) |
| Quoted attribute | `htmlspecialchars()` with `ENT_QUOTES` | The quotes and tags were escaped, and the original input stayed inside the field. [Source](lesson2/images/destinations-card7-attribute-source.jpg) |
| href | HTTP and HTTPS allow-list and `htmlspecialchars()` | The unsafe URL did not create a link. The valid link had `&amp;` in the source and both query parameters worked. [Blocked source](lesson2/images/destinations-card7-href-source.jpg) / [Valid source](lesson2/images/destinations-link-source.jpg) / [Followed link](lesson2/images/destinations-link-followed.jpg) |
| JavaScript string | `json_encode()` with HTML-safe flags | The apostrophe and ampersand became `\u0027` and `\u0026`, but O'Brien & Sons still appeared exactly as entered. [Source](lesson2/images/destinations-card7-script-source.jpg) |

[Rendered text](lesson2/images/destinations-text-rendered.jpg) / [Rendered link](lesson2/images/destinations-link-rendered.jpg)

`htmlspecialchars()` alone is not enough for the href and JavaScript string. The href needs URL validation to block unsafe schemes, while JavaScript needs JSON encoding to keep the original input as a string.

All four tests passed after the fixes. The before-fix demonstrations remain unverified.

Week 15 Lesson 2 - Task 3

I added a CSP header to all four Week 15 pages without allowing inline scripts or styles. I checked the console in Edge before and after the fixes.

| Console violation | What broke | Fix |
|---|---|---|
| Executing inline script violates `script-src 'self'`. | The JavaScript result in destinations.php was blank. | Moved the script to `assets/destinations.js` and passed the encoded value through a data attribute. |
| Applying inline style violates `style-src 'self'`. | The comment formatting stylesheet was blocked. | Moved the CSS to `assets/comments.css`. |

[Before](lesson2/images/csp-before.jpg) / [After](lesson2/images/csp-after.jpg) / [Console results](lesson2/images/csp-console.txt)

After the fixes, all four pages returned HTTP 200 with the CSP header and no console errors. The comment styles worked again, and the JavaScript displayed O'Brien & Sons exactly as entered. I also checked the HTML tags, blocked FTP URL, and valid HTTP link.

CSP is a safety net because it blocks unauthorized scripts if escaping fails, but it does not fix the vulnerable code itself.

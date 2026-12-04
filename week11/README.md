Week 11 Lesson 1 - Task 1:

Tested the Week 5-6 JavaScript page on XAMPP on December 4, 2026.

| Request | Status | Content-Type | Body size |
|---|---|---|---:|
| index.html | 200 | text/html | 966 B |
| css/style.css | 200 | text/css | 0 B |
| js/app.js | 200 | text/javascript | 1974 B |
| missing.html | 404 | text/html; charset=iso-8859-1 | 295 B |

Access log (C:\xampp\apache\logs\access.log, referrer and user-agent omitted):

```text
::1 - - [04/Dec/2026:13:04:30 +0800] "GET /week5-6/index.html HTTP/1.1" 200 966
::1 - - [04/Dec/2026:13:04:30 +0800] "GET /week5-6/css/style.css HTTP/1.1" 200 -
::1 - - [04/Dec/2026:13:04:30 +0800] "GET /week5-6/js/app.js HTTP/1.1" 200 1974
::1 - - [04/Dec/2026:13:03:08 +0800] "GET /week5-6/missing.html HTTP/1.1" 404 295
```

The HTML, CSS and JavaScript returned 200. The CSS file is empty, which explains the 0-byte body. The missing file returned 404 in both the browser and the log because Apache could not find it under the document root.

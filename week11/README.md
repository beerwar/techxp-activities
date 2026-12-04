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


Week 11 Lesson 1 - Task 2:

| Failure | Status | Cause |
|---|---:|---|
| no-index/ | 403 | No index file and directory listing disabled by Options -Indexes. |
| error.php | 500 | Uncaught RuntimeException on line 4. |
| style.css | 404 | Renamed style.css to style-backup.css while the HTML still linked to style.css. |

Access log:

```text
::1 - - [04/Dec/2026:13:08:42 +0800] "GET /week11-task2/no-index/ HTTP/1.1" 403 298
::1 - - [04/Dec/2026:13:08:52 +0800] "GET /week11-task2/error.php HTTP/1.1" 500 -
::1 - - [04/Dec/2026:13:09:23 +0800] "GET /week11-task2/index.html?check=broken-css HTTP/1.1" 200 183
::1 - - [04/Dec/2026:13:09:23 +0800] "GET /week11-task2/style.css HTTP/1.1" 404 295
```

Apache error log (relevant excerpts):

```text
[Fri Dec 04 13:08:42.193874 2026] AH01276: Cannot serve directory C:/xampp/htdocs/week11-task2/no-index/: No matching DirectoryIndex ... found, and server-generated directory index forbidden by Options directive
[Fri Dec 04 13:08:52.221119 2026] PHP Fatal error: Uncaught RuntimeException: Week 11 Task 2 deliberate failure in C:\xampp\htdocs\week11-task2\error.php:4
```

The PHP response was blank because display_errors was off. The error log still showed the exact file and line. Production sites hide technical errors from visitors so they do not expose internal paths or code details.

The automated Edge network capture showed index.html returning 200 and style.css returning 404. After restoring the PHP code and the original CSS filename, both returned 200 again. Tests were performed in a separate local XAMPP folder.


Week 11 Lesson 1 - Task 3:

Project: Week 3 - Diwata Pares

Backups: httpd.conf.bak, extra/httpd-vhosts.conf.bak and hosts.bak in C:\xampp\apache\conf.

Windows hosts mapping:

```text
127.0.0.1 carinderia.test
```

Virtual host in httpd-vhosts.conf:

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>

<VirtualHost *:80>
    ServerName carinderia.test
    DocumentRoot "C:/xampp/htdocs/carinderia"
    <Directory "C:/xampp/htdocs/carinderia">
        Options Indexes FollowSymLinks
        AllowOverride Options
        Require local
    </Directory>
</VirtualHost>
```

Apache syntax test: Syntax OK. The project loaded at http://carinderia.test/ after restarting Apache.

Added .htaccess inside carinderia/images:

```apache
Options -Indexes
```

| Request | Before | After |
|---|---:|---:|
| carinderia.test/images/ | 200 (file listing) | 403 (Forbidden) |
| carinderia.test/ | 200 | 200 |
| carinderia.test/images/pares.svg | 200 | 200 |

Access log:

```text
127.0.0.1 - - [04/Dec/2026:13:27:30 +0800] "GET /images/ HTTP/1.1" 200 1430
127.0.0.1 - - [04/Dec/2026:13:27:41 +0800] "GET /images/ HTTP/1.1" 403 304
127.0.0.1 - - [04/Dec/2026:13:27:41 +0800] "GET /images/pares.svg HTTP/1.1" 200 907
```

Options -Indexes is a security setting because it prevents visitors from browsing the filenames inside a folder, although it does not block direct access to known public files.

The original Week 3 files were kept unchanged.

Week 11 Lesson 2 - Task 1:

Server diagnostic page: server-check.php
Tested on http://carinderia.test/server-check.php on December 4, 2026.

| Fact | Actual value |
|---|---|
| PHP version | 8.3.30 |
| Server software | Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.3.30 |
| Document root | C:/xampp/htdocs/carinderia |
| This file | C:\xampp\htdocs\carinderia\server-check.php |
| php.ini in force | C:\xampp\php\php.ini |
| error_log | (server default) |
| display_errors | 1 (on) |
| upload / post | 2M / 8M |
| memory / time | 128M / 30s |
| timezone | Asia/Manila (2026-12-04 13:50) |
| pdo_mysql | yes |

| Request | Status |
|---|---:|
| Without key | 404 |
| Incorrect key | 404 |
| Correct key | 200 |

The diagnostic page uses a random secret verified with hash_equals and its SHA-256 hash. The actual key is stored temporarily outside the repository. Access is also restricted to localhost. No server configuration was changed.


Week 11 Lesson 2 - Task 2:

1. Server software

PHP SERVER_SOFTWARE: Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.3.30

Browser network response (http://carinderia.test/):

```text
HTTP status: 200
Server: Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.3.30
```

Both sources report the same Apache version.

2. Is .htaccess being read?

A temporary folder with index.html and .htaccess was tested. The nonsense line `!!! this is not a directive !!!` was added and then removed.

```text
Before: 200
With nonsense directive: 500
After restore: 200
```

Apache error log: `C:/xampp/htdocs/carinderia/htaccess-test/.htaccess: Invalid command '!!!', perhaps misspelled or defined by a module not included in the server configuration`

Access log:

```text
127.0.0.1 - - [04/Dec/2026:14:21:55 +0800] "GET /htaccess-test/ HTTP/1.1" 200 60
127.0.0.1 - - [04/Dec/2026:14:21:55 +0800] "GET /htaccess-test/ HTTP/1.1" 500 638
127.0.0.1 - - [04/Dec/2026:14:21:56 +0800] "GET /htaccess-test/ HTTP/1.1" 200 60
```

If the page had continued returning 200 with the nonsense line, I would conclude that .htaccess was not being read, possibly because AllowOverride was disabled or the file was in the wrong location. The temporary test folder was removed after restoring the valid rule.

3. Active php.ini

php_ini_loaded_file(): C:\xampp\php\php.ini
ini_get("post_max_size"): 8M

Located in php.ini on line 691:

```ini
post_max_size = 8M
```

The runtime value and the setting in the active file match. No permanent Apache or PHP configuration changes were made.


Week 11 Lesson 2 - Task 3:

Used a copy of the Week 8 add-student.php form in week11. The original Week 8 form was kept unchanged.

Test data: Agaw, score 85, section 3-A, and 9 MiB of extra text. The total POST body was 9,437,223 bytes, exceeding the active post_max_size of 8M (8,388,608 bytes).

Before the guard:

```text
Name is required.
Score must be a number.
Choose a valid section.
```

PHP discarded the POST fields before the form validation ran, even though all three fields were filled in.

After adding the guard before normal field validation:

```text
That upload was too large. The limit is 8M.
```

The three misleading validation messages no longer appeared. XAMPP also displayed a PHP startup warning for the oversized request because display_errors is enabled. The warning was recorded in the Apache error log.

```text
PHP Request Startup: POST Content-Length of 9437223 bytes exceeds the limit of 8388608 bytes in Unknown on line 0
```

Access log (before and after):

```text
::1 - - [04/Dec/2026:14:38:32 +0800] "POST /week11/add-student.php HTTP/1.1" 200 2182
::1 - - [04/Dec/2026:14:39:14 +0800] "POST /week11/add-student.php HTTP/1.1" 200 2348
```

Both responses were HTTP 200 because PHP returned an HTML page. The log sizes are response sizes, not the size of the submitted body. A normal valid submission still returned 302 and ordinary missing-field validation still worked.

No Apache or PHP configuration settings were changed. The 9 MiB test-data button is shown only for loopback requests.

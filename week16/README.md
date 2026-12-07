Week 16 Lesson 1 - Task 1

I used the Week 10 users table for registration and login. The new login counter table is in `lesson1/schema.sql`, which I imported into the local Week 10 database. Registration stores the password with `password_hash()`, and login checks it with `password_verify()`. I set HttpOnly and SameSite=Lax before starting the session and regenerated the session ID before setting the user details.

| Test | Result |
|---|---|
| Registration | The stored password was a hash, not plain text. |
| Session cookie | HttpOnly was enabled and SameSite was Lax. |
| Session regeneration | The session ID changed after login. |
| Wrong password and unknown email | Both returned byte-identical responses with the same error message. |
| Failed attempts | The first attempt took 172 ms, the second 145 ms, and the third 1,441 ms. The account counter reached three. |
| Logout | The cookie expired, and going back to the dashboard returned to the login page. |

[Dashboard](lesson1/images/login-dashboard.jpg) / [After logout and Back](lesson1/images/logout-back.jpg) / [Test results](lesson1/images/login-test-results.txt)

I used a database counter for failed attempts by account and IP. The failure count resets after a 15-minute window, and successful login clears the account counter. Secure cookies are enabled for HTTPS and non-local hosts but disabled for the HTTP localhost test.

Tests were run on a temporary local PHP server with Edge DevTools Protocol using a test account. Session IDs are represented by fingerprints in the evidence instead of exposing cookie values. The test account and its counters were removed. HTTPS was not tested. I also checked the XAMPP pages after Apache started: registration and login returned HTTP 200, and the dashboard redirected to login. The full browser retest under Apache was not completed.

Week 16 Lesson 1 - Task 2

I added a notes page where each user can create and view their own notes. I tested with two temporary accounts on localhost. Before the fix, I tested the ID-only query in an isolated localhost fixture with two synthetic notes. Requesting the other note returned HTTP 200 and showed Synthetic note B. After adding the owner to the query, the same request returned HTTP 404. The fixture used a simulated user and was removed after testing; the actual app was kept protected.

Fixed query:

```sql
SELECT title, body FROM week16_notes WHERE id = ? AND user_id = ?
```

The owner comes from the session, not the URL or form.

| Test | Result |
|---|---|
| User A opens their own note (ID 1) | HTTP 200 |
| User A requests User B's note (ID 2) | HTTP 404 |
| User B opens their own note (ID 2) | HTTP 200 |
| User B requests User A's note (ID 1) | HTTP 404 |
| Invalid ID | HTTP 404, same response as a denied record |
| Visitor without a login | Redirected to login |

Both accounts only saw their own notes in the list. Returning 404 instead of 403 gives less information because it does not confirm whether someone else's record exists.

[Before and after HTTP fixture](lesson1/images/ownership-http-fixture.txt) / [Two-account test results](lesson1/images/ownership-test-results.txt)

The tests ran under XAMPP using two separate HTTP sessions. Both test accounts and their notes were removed afterward.

Week 16 Lesson 1 - Task 3

(a) Session fixation

I tested session regeneration in an isolated PHP fixture using temporary session storage.

| Test | Before | After | Result |
|---|---|---|---|
| Without regeneration | fb950bedc21e | fb950bedc21e | Same ID |
| With regeneration | e4e19913c5c8 | 44384c74821f | New ID; old session file removed |

The values are fingerprints of the session IDs, not the actual cookie values. Without regeneration, a session ID known before login could remain valid after authentication. Calling `session_regenerate_id(true)` after password verification and before storing the user details prevents that old ID from becoming an authenticated session. My actual login already uses this protection.

(b) Session hijacking and HttpOnly

I tested a harmless cookie in Edge with HttpOnly disabled and enabled.

| Test | JavaScript can read the cookie |
|---|---|
| Without HttpOnly | Yes |
| With HttpOnly | No |

HttpOnly prevents JavaScript from reading the session cookie, but it does not invalidate a session ID that someone already obtained. The server normally treats a valid session ID as proof of the existing session, even if a different browser presents it. HttpOnly also does not stop scripts from making authenticated requests or replace HTTPS and CSRF protection.

[Session test results](lesson1/images/session-fixture-results.txt) / [Without HttpOnly](lesson1/images/httponly-unprotected.jpg) / [With HttpOnly](lesson1/images/httponly-protected.jpg)

The first experiment used an isolated PHP fixture, and the second used an inert cookie. I did not disable protection in the actual login or transfer an authenticated cookie between browsers, so the complete two-browser hijacking experiment remains unverified. Temporary fixtures were removed, and the original protections stayed enabled.

Week 16 Lesson 2 - Task 1

I added a Delete Note action using a POST form with a CSRF token from `random_bytes(32)`. The handler checks the token with `hash_equals()` before deleting anything and checks that the note belongs to the logged-in user.

| Test | Result |
|---|---|
| Local test form before token protection | HTTP 200; synthetic note deleted |
| Same form after token protection | HTTP 403; synthetic note still present |
| Missing or incorrect token in the actual app | HTTP 403 |
| Attempt to delete another user's note | HTTP 404 |
| GET request | HTTP 405 |
| Valid form for my own note | Note deleted successfully |

HttpOnly does not stop CSRF because the browser still sends the cookie with the request. HTTPS encrypts the request but does not prove that the user intended it. Input validation does not stop CSRF because the submitted note ID can be valid.

[Before](lesson2/images/csrf-before.jpg) / [After](lesson2/images/csrf-after.jpg)

I used the same form from a second localhost port against a disposable PHP fixture for the before-and-after browser comparison. The actual app stayed protected and was tested separately with two temporary accounts in XAMPP. The fixture, test accounts, and notes were removed after testing.

Week 16 Lesson 2 - Task 2

I added the security headers in `lesson2/headers.php` and included it in the shared session file. I verified all eight application endpoints using `curl -I`.

Local HTTPS response from `curl -k -I https://localhost/week16/lesson1/login.php`:

```text
HTTP/1.1 200 OK
Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'
X-Content-Type-Options: nosniff
Referrer-Policy: strict-origin-when-cross-origin
Strict-Transport-Security: max-age=31536000; includeSubDomains
```

HSTS is sent only over HTTPS. I used the local certificate without checking its trust.

| Console violation | What I changed |
|---|---|
| None | The pages already used external JavaScript, so nothing broke and no scripts needed moving. |

I tested registration, login, adding, viewing and deleting notes, and logout in Edge. Everything worked without console errors or `unsafe-inline`.

[Working delete note page](lesson2/images/headers-deleted.jpg)

Week 16 Lesson 2 - Task 3

I reviewed my Week 16 notes and authentication app, including the Week 10 database connection it uses. I used the [OWASP Top 10:2021](https://top10.owasp.org/en/) categories from the lesson, although the [2025 edition](https://top10.owasp.org/2025/) is now available.

| Category | Status | My findings |
|---|---|---|
| A01 - Broken Access Control | Covered | I check the logged-in user and note ownership before viewing or deleting records, and use CSRF tokens. |
| A02 - Cryptographic Failures | Finding | Passwords are hashed, but localhost still accepts HTTP and disables Secure for HTTP sessions (`lesson1/session.php:6-14`). |
| A03 - Injection | Covered | I use prepared statements and escape displayed user input. |
| A04 - Insecure Design | Finding | I validate note length but have no limit on how many notes a user can create (`lesson1/notes.php:16-20`). |
| A05 - Security Misconfiguration | Finding | The security headers are enabled, but the shared config is still within the web root (`../week10/db.php:2`). |
| A06 - Vulnerable and Outdated Components | Finding | No third-party files are shipped in Week 16. My local stack uses PHP 8.3.30, Apache 2.4.58, MariaDB 10.4.32 and OpenSSL 3.1.3, which need security updates (see advisory checks below; `../week10/db.php:5-12`, `lesson2/headers.php:9-10`). |
| A07 - Identification and Authentication Failures | Covered | I use password hashing, generic login errors, failed-attempt delays, session regeneration and secure logout. |
| A08 - Software and Data Integrity Failures | Not applicable | My app does not download updates, external scripts or deserialize untrusted objects. |
| A09 - Security Logging and Monitoring Failures | Finding | I count failed attempts but do not log successful logins or CSRF rejections as security events (`lesson1/login.php:39-46`, `lesson2/delete-note.php:10-12`). |
| A10 - Server-Side Request Forgery | Not applicable | My app does not fetch URLs supplied by users. |

Dependency check (December 7, 2026): I found no Bootstrap, CDN scripts, Composer packages or other third-party files in this app. The only JavaScript file is my local `dashboard.js`. I checked the installed server components separately:

| Component | Installed version | Public advisory check |
|---|---|---|
| PHP | 8.3.30 | [PHP 8.3.31 security release](https://www.php.net/releases/8_3_31.php) and [PHP security advisories](https://github.com/php/php-src/security/advisories) show newer security fixes. |
| Apache HTTP Server | 2.4.58 | [NVD CVE-2024-24795](https://nvd.nist.gov/vuln/detail/cve-2024-24795) lists this version as affected. |
| MariaDB | 10.4.32 | [MariaDB CVE list](https://mariadb.com/docs/server/security/cve) and [maintenance status](https://mariadb.org/still-on-mariadb-10-6-why-your-next-upgrade-is-a-security-decision/) checked; 10.4 is unsupported. |
| OpenSSL (Apache) | 3.1.3 | [OpenSSL advisories](https://openssl-library.org/news/vulnerabilities-3.1/) list security fixes after this version. |

Secrets audit:

- Above document root? No. I reuse `week10/config.php`, and the Week 10 folder is linked inside XAMPP's htdocs. The file needs to be moved outside the web root.
- In .gitignore? Yes. `git check-ignore -v week10/config.php` confirmed the rule on line 2 of the root .gitignore.
- Ever committed? No matching config.php commit was found in the available Git history using `git log --all --full-history` for the config.php paths. The example config is tracked instead.

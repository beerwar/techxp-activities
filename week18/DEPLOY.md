Week 18 Lesson 1 - Task 3

Deployment

Release: 115571a (favicon fix); previous runtime release: bb8089a.

Track A: [Local rehearsal](http://localhost/week18-rehearsal-b/week16/lesson1/register.php)

Track B: [TechXP](https://2450121.techxp.me/week17-18/week16/lesson1/register.php)

Before

- [x] Committed and pushed the portable release; 17 unit tests and the local release journeys passed.
- [x] Backed up the previous live code and all three empty application tables to my PC, outside the repository.
- [x] Kept both previous release directories and downloaded code backups for rollback.

Deploy

- [x] Uploaded an archive from the same clean Git revision as Track A using secure file transfer.
- [x] Verified the release archive checksum, PHP syntax and all 18 deployed file hashes.
- [x] Local database schema imported and verified. Reused the existing three empty prefixed tables on TechXP; a new database or schema migration was not needed.
- [x] External config.php kept in place with debug disabled.
- [x] Runtime files 644, directories 755, external configuration 600.

Secure

- [x] Existing HTTPS certificate works; HTTP redirects with 301 and the live cookie has Secure, HttpOnly and SameSite=Lax.
- [x] Production configuration warning probe: display_errors=0, log_errors=1. The warning was hidden from the private HTTP response and recorded in the log. The saved TechXP log was checked again: PHP Warning: Week18 controlled warning 6c75268a10db (8 December 2026, 19:24:11 Europe/Berlin).
- [ ] Direct PHP-FPM warning test: origin-only TLS verification failed and the follow-up probe could not be executed. The private server test passed; temporary probes were removed. The PHP-FPM error.log viewer displayed no entries during the manual check.
- [x] No SQL, Git metadata, real config or temporary PHP probes in the deployed directory.
- [x] Removed the synthetic test account and note; directory request returns 403.

Smoke test

| Journey | Local | TechXP |
|---|---|---|
| Registration and login | Passed | Passed |
| Reject blank password | Passed | Passed |
| Open dashboard | Passed | Passed |
| Create, list and read note | Passed | Passed |
| Reject delete without CSRF token | 403 | 403 |
| Delete note and confirm zero count | Passed | Passed |
| Deleted note unavailable | 404 | 404 |
| Logout and protect dashboard | Passed | Passed |
| Update note | N/A - no edit feature | N/A - no edit feature |
| Other account cannot view owner's note | Passed in Task 2 | Manual test: 404 Note not found ([screenshot](images/idor-live-404.png)) |
| Registration fits 390 x 844 viewport | Passed | Passed |
| Browser console | 0 errors | 1 CSP violation on registration and login; no failed resource requests |
| Physical phone on mobile data | N/A - local rehearsal | Passed - all six checks |

The functional smoke test used HTTP requests on bb8089a. The favicon-only update passed all 17 unit tests, server PHP syntax checks and the repeated browser checks. Edge mobile emulation checked registration and live login. I also confirmed all six phone checks using mobile data: register, log in, create a note, open it, delete it and log out.

A vs B differences

| Track A | Track B | Cause |
|---|---|---|
| Apache on Windows | Nginx on Linux | Different hosting stacks. Local .htaccess protects rehearsal files; no .htaccess was deployed to Nginx. The live directory returns 403, with PHP setting security headers. |
| Separate database | Three prefixed tables | Hosting account is limited to one database. |
| HTTP | HTTPS with 301 redirect | Existing hosted certificate and redirect; Secure cookie enabled on HTTPS. |
| PHP 8.3.30 / MariaDB 10.4.32 | PHP CLI 8.4.26 / MySQL 8.4.11-11 | Different installed versions. |
| No registration console errors | One CSP violation | Cloudflare adds an inline script that the existing CSP blocks. The missing favicon caused a separate 404; the local SVG favicon fixed it on both tracks. I kept the CSP unchanged. |

Performance budget

- [x] Before each release, verify the live registration page transfers no more than 50 KB and achieves LCP of 2.5 seconds or less, CLS below 0.1 and Lighthouse Performance, Accessibility and SEO scores of at least 90 on mobile with Slow 4G and a cold cache. Latest audit: 2,851 B, LCP 1.2 s, CLS 0, scores 100/97/92 respectively.

Latest SEO deployment: 1b0695e runtime files deployed to TechXP. Public registration and login, sitemap and preview image returned HTTP 200. The registration page transferred 2,892 bytes on Slow 4G with cache disabled. Transfer and Lighthouse budgets passed; the Messenger share preview displayed the correct title and image for register.php?v=2. The final authenticated smoke retest passed 6/6 checks locally and 6/6 on TechXP, including registration, login, private dashboard, logout and access protection. Both disposable accounts were removed. The plain robots.txt URL retained a stale CDN response, but a fresh cache-miss request returned the corrected file.

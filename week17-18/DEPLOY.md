Weeks 17-18 - Deployment

Track A - Local

I cloned my project into htdocs and imported `week16/lesson1/schema.sql` into a separate database named `wst_week17_18_local`. I used a restricted database user and placed `config.php` outside the document root.

[Local site](http://localhost/week17-18-local/week16/lesson1/login.php)

Track B - TechXP

I uploaded the same application through SFTP and imported the schema using the `wst_w17_18_` table prefix because my hosting account cannot create another database. I placed `config.php` above the document root, disabled error display and verified the existing HTTPS redirect. All 15 PHP and JavaScript files matched the local clone.

[Live site](https://2450121.techxp.me/week17-18/week16/lesson1/login.php)

Smoke test

| Test | Local | TechXP |
|---|---|---|
| Register and log in | Passed | Passed |
| Open dashboard and notes list | Passed | Passed |
| Add and view a note | Passed | Passed |
| Delete without CSRF token | 403 | 403 |
| Delete my note and update count | Passed | Passed |
| Logout and reopen dashboard | Redirected to login | Redirected to login |

I tested the live site using Edge's mobile viewport (390 x 844). I still need to test it on a physical phone. Test accounts were removed.

A vs B differences

| Local | TechXP | Reason |
|---|---|---|
| Apache | Nginx | Nginx ignores .htaccess, so I kept the security headers in PHP. |
| Separate database | Prefixed tables | My hosting account is limited to one database. |
| HTTP | HTTPS with 301 redirect | The hosted site already has HTTPS. |
| PHP 8.3.30 / MariaDB 10.4.32 | PHP CLI 8.4.26 / MySQL 8.4.11-11 | Different installed server versions. |
| No CSP violations | 12 CSP violations | Likely caused by Cloudflare's injected script. My app still worked without changing the CSP. |

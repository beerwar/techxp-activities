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

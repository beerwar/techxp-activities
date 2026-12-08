Week 17 Lesson 2 - Release Checklist

Week 16 notes and authentication app

Run locally with a test database and two test accounts before deployment.

| Steps | Expected result | Done |
|---|---|---|
| Register with a password of 12 spaces | Validation error | [x] |
| Register with a new email | Account created and redirected to login | [x] |
| Register again with the same email | Same generic response, no duplicate account | [x] |
| Log in with the wrong password | Generic error, dashboard stays protected | [x] |
| Log in with the correct password | Dashboard opens | [x] |
| Add a note to an empty list | Note saved and total becomes 1 | [x] |
| Open my note containing HTML tags | Note opens and tags display as text | [x] |
| Log in to another account and try the first account's note | Empty list and 404 for view and delete | [x] |
| Submit a delete request without the CSRF token | 403, note remains | [x] |
| Delete my own note | Confirmation, total becomes 0, old note returns 404 | [x] |
| Log out and reopen the dashboard | Redirected to login | [x] |

All 11 rows passed using local HTTP requests against a separate test database. Two test accounts and zero remaining notes were confirmed before removing the test database. Browser layout and visual behavior were not checked in this run.

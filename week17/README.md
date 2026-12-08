Week 17 Lesson 1 - Task 2

The HEAD marker showed the Account Login heading from main. The separator divided it from the Student Login heading from feature-x. I kept both meanings by using Student Account Login and removing the conflict markers. The resolved page returned HTTP 200 and passed the PHP syntax check.

Week 17 Lesson 1 - Task 3

[Pull request](https://github.com/beerwar/techxp-17/pull/1)

The diff made it easier to see that the email escaping and autocomplete changes only affected the form and not the login logic.

Week 17 Lesson 2 - Task 1

I used a copy of my Week 10 project on the debug/week17 branch and tested it again the next day.

1. Reproduce: I expected a nonexistent name to stay in the search box and return no matches. Both failed on a653d5f.
2. Narrow: I expected the middle commit to show whether the bug was introduced before or after it. Git bisect tested 907e23f and both checks failed.
3. Hypothesise: I expected the earlier title change to be unrelated to search. Both checks passed on b57ca90, so Git identified 907e23f as the first bad commit.
4. Wrong turn: The test loop repeated the good commit twice after Git had already found the first bad commit. It did not change the result.
5. Change one thing: The diff showed that the form sent q but PHP read query. I expected restoring q to fix the search, and both checks passed after changing that line.
6. Verify: I expected the other two changes to remain intact. PHP syntax passed, the empty-result message appeared, and the new title and button still rendered.

[Debugging commits](https://github.com/beerwar/techxp-17/commit/a4b1923)

Week 17 Lesson 2 - Task 2

I used a local copy of my Week 12 API page in XAMPP.

| Panel | What I observed |
|---|---|
| [Console](images/console.png) | The fetch received HTTP 500 and loadStudents() threw an error. |
| [Network](images/network.png) | The request without a valid API key returned HTTP 401 and an unauthorized JSON response. |
| [Elements](images/elements.png) | The color from #refresh won over the button selector because it has higher specificity. |
| [Sources](images/sources.png) | A debugger statement paused loadStudents() with loading set to true, page set to 1 and totalPages set to 0. |
| [Application](images/application.png) | My anonymous test session had HttpOnly and SameSite=Lax, but not Secure on local HTTP. The cookie value is redacted. |

Apache error log:

```text
[08-Dec-2026 22:18:15 Asia/Manila] PHP Fatal error: Uncaught RuntimeException: Week 17 deliberate debug failure in C:\xampp\htdocs\week17-devtools\api\students.php:9
```

The line I added temporarily at line 9 of the API copy was:

```php
throw new RuntimeException("Week 17 deliberate debug failure");
```

I traced the 500 to the PHP error log, restored the endpoint, and confirmed that the request returned 401 again. The original Week 12 files and database were not changed. The temporary lab and browser profile were removed.

Week 17 Lesson 2 - Task 3

I moved the registration validation into validRegistration() so it can be tested without the database or form. The first run passed 12 of 13 tests but accepted a password containing only spaces. I added a nonblank check without removing spaces from normal passphrases. After adding four more edge cases, all 17 tests passed using php tests.php.

[Tests](tests.php) / [Release checklist](TESTS.md)

Week 18 Lesson 1 - Task 1

I cloned the committed Week 16 application into a new htdocs folder. The schema was present, but the registration page returned 500 because the installation had no configuration entry. There was also no config.example.php for Week 16.

I added the missing configuration example with blank database values. Each fresh installation needs its own entry in config.php above the document root and a separate database imported from lesson1/schema.sql.

I imported the committed schema into two separate databases and used restricted database accounts. Both fresh clones returned HTTP 200 after their configuration entries were added. The second clone includes config.example.php, and all 16 PHP files passed the syntax check.

| Rehearsal | Commit | Release checklist |
|---|---|---|
| First clone | adc3568 | 11/11 passed |
| Second clone | b9e571d | 11/11 passed |

I checked registration, login, note creation, viewing, ownership, CSRF, deletion and logout through local HTTP requests. Both test accounts were removed from each database, leaving zero users and zero notes.

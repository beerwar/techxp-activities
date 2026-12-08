Week 18 Lesson 1 - Task 1

I cloned the committed Week 16 application into a new htdocs folder. The schema was present, but the registration page returned 500 because the installation had no configuration entry. There was also no config.example.php for Week 16.

I added the missing configuration example with blank database values. Each fresh installation needs its own entry in config.php above the document root and a separate database imported from lesson1/schema.sql.

I imported the committed schema into two separate databases and used restricted database accounts. Both fresh clones returned HTTP 200 after their configuration entries were added. The second clone includes config.example.php, and all 16 PHP files passed the syntax check.

| Rehearsal | Commit | Release checklist |
|---|---|---|
| First clone | adc3568 | 11/11 passed |
| Second clone | b9e571d | 11/11 passed |

I checked registration, login, note creation, viewing, ownership, CSRF, deletion and logout through local HTTP requests. Both test accounts were removed from each database, leaving zero users and zero notes.

Week 18 Lesson 1 - Task 2

I moved the environment settings into one loader. All page links, form actions, redirects and asset URLs use base_url, with the current installation path as the fallback. Includes use __DIR__, and the real configuration stays outside the document root.

I exported the schema from the rehearsal database using mysqldump --no-data, removed the current auto-increment counters and kept only the three table definitions. A fresh import created all three tables with zero rows.

| Check | Result |
|---|---|
| Hard-coded Windows paths or local URLs in runtime code | None |
| Mixed-case runtime filenames | None |
| Real configuration tracked | No |
| debug=true | Warning displayed and logged |
| debug=false | Warning hidden and logged |
| Unit tests | 17/17 passed |
| Week 16 HTTP journeys | 10/10 passed |
| Relocated Rehearsal B HTTP journeys | 10/10 passed |
| Generated login link in Rehearsal B | Correct subfolder |

The debug checks used a separate local probe, not the live site.

Week 18 Lesson 2 - Task 1

I measured the [live registration page](https://2450121.techxp.me/week17-18/week16/lesson1/register.php) using Lighthouse mobile. I chose registration because it had the larger HTML response of the two public entry pages.

| Metric | Baseline |
|---|---:|
| Performance | 100 |
| Accessibility | 97 |
| Best Practices | 92 |
| SEO | 82 |
| LCP | 1.2 s |
| CLS | 0 |
| Transferred bytes | 2,482 |

[Lighthouse baseline](images/lighthouse-before.png)

For the network measurement, I used Edge mobile emulation (390 x 844), disabled cache and simulated Slow 4G at 1.6 Mbps download, 0.75 Mbps upload and 150 ms latency. The transferred byte total uses the browser network events and is from a separate run.

| Rank | Request | Transferred | Verdict |
|---|---|---:|---|
| 1 | register.php | 1,924 B | The registration form needs this HTML; it is already small and compressed with zstd. |
| 2 | lesson1/assets/favicon.svg | 558 B | The site icon is already a small vector image and uses Brotli compression. |

Only two network requests completed, so there are no other assets to rank. There are no photos on this page and its scripts elsewhere already use defer. SEO is the main improvement opportunity. Lighthouse reported a missing meta description and an invalid robots.txt with 192 errors.

Week 18 Lesson 2 - Task 2

I checked the same live registration page separately for images, deferred scripts and compression. The app already had these optimizations where applicable, so I did not add unnecessary images, change working script tags or turn compression off.

I used Edge mobile emulation at 390 x 844, cache disabled, 1.6 Mbps download, 0.75 Mbps upload and 150 ms latency for each run. I compared the compressed HTML body separately because the browser did not request the favicon again on repeat navigation.

| Check | Before (HTML body) | After audit (HTML body) | Result |
|---|---:|---:|---|
| Resize and convert images | 1,042 B | 1,043 B | N/A - no photo or img tags |
| Add defer | 1,043 B | 1,041 B | Already present on all three script tags; none on registration |
| Enable compression | 1,041 B | 1,042 B | Already active; HTML uses zstd and SVG uses Brotli |

The original HTML body was 2,078 B and the final compressed body was 1,042 B, about 49.9% smaller. The fresh repeat run transferred 2,659 B including the favicon. The three following navigations transferred 1,832 B, 1,797 B and 1,795 B respectively, with no new favicon request. These are repeat measurements, not gains from code changes.

The live dashboard.js matched the committed file and returned HTTP 200. All 17 registration unit tests passed. No new optimization was necessary on this app. The literal three-change exercise and separate Lighthouse after-runs were not performed; the measurements above verify the existing optimizations instead.

Week 18 Lesson 2 - Task 3

I added unique titles and descriptions to all six pages. Each page has one h1, and the private pages use noindex. Registration and login include canonical links and Open Graph tags with a preview image. The sitemap lists only the two public pages.

The original robots.txt URL returned an HTML fallback rather than a robots file. I prepared the actual root robots.txt and sitemap.xml in week18/seo.

I checked the queries in the notes application. There are no queries inside the note-rendering loops. EXPLAIN showed the notes list uses the existing user_id index, so another index was unnecessary. The registration GET had zero application SQL statements but opened one PDO connection. I moved the database connection into the validated POST branch on registration and login.

| Registration GET | Before | After |
|---|---:|---:|
| Application SQL statements | 0 | 0 |
| PDO connections | 1 | 0 |

All 17 registration unit tests passed. The six pages each have one h1 and one meta description. I deployed the updated app, robots.txt and sitemap.xml. The public pages and preview image return HTTP 200, and the canonical URLs are correct. A fresh robots.txt request returns the new directives and sitemap URL, but the plain URL still returned the cached HTML fallback from Cloudflare. I left the provider-managed crawler rules unchanged. The live registration page transferred 2,892 B over the same simulated Slow 4G conditions, compared with 2,482 B before the SEO update. The 50 KB transfer budget passes. The final Lighthouse 13.5.0 mobile CLI audit used the same live URL and simulated Slow 4G (150 ms RTT, 1,638.4 Kbps, 4x CPU slowdown). I shared the registration URL with ?v=2 in Messenger on my phone. The preview displayed the Private Notes image, the page title and the domain. [Messenger preview](images/social-preview.jpg). I retested the updated release locally and on TechXP. Both passed all six checks: registration metadata, registration POST, login POST, private dashboard with noindex, logout and protected dashboard after logout. I removed the disposable test account from each database.

| Lighthouse metric | Before | After |
|---|---:|---:|
| Performance | 100 | 100 |
| Accessibility | 97 | 97 |
| Best Practices | 92 | 92 |
| SEO | 82 | 92 |
| LCP | 1.2 s | 1.2 s |
| CLS | 0 | 0 |

[Lighthouse after](images/lighthouse-after.png)

The final report measured 2,851 B total byte weight. The meta description audit passed, but the cached robots.txt still reported 192 errors. Lighthouse also warned that the test CPU was slower than expected. The before report used Edge DevTools; the after report used the Lighthouse CLI with Edge. All budget thresholds passed.

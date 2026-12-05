Week 13 Lesson 1 - Task 1: A Gallery That Respects the User Core

I created a gallery of six Filipino dishes with meaningful alt text, width and height attributes, and lazy loading except for the first image.

I resized the original images, converted them to WebP, and compressed them to reduce their file sizes.

Network Comparison

| Measurement | Before | After |
|---|---:|---:|
| Image requests | 6 | 6 |
| Image weight | 9,597 KB | 251 KB |
| Total transferred | 9,635 KB | 289 KB |
| Load time | 428 ms | 92 ms |
| Image format | JPEG | WebP |

I reduced the gallery's image weight from 9.597 MB to 251 KB, a reduction of approximately 97.38%.

Responsive Image Test

| Viewport | Selected image |
|---|---|
| Desktop | pares-1200.webp |
| Narrow window | pares-800.webp |
| Mobile | pares-400.webp |

The width and height attributes reserve space for the images, preventing layout shift during the tested reloads.

Week 13 Lesson 1 - Task 3: Break It Deliberately Challenge

| Fault | Symptom and diagnosis | Fix |
|---|---|---|
| Wrong filename case | Windows returned 200; a temporary case-sensitive Apache rule reproduced a 404 in Network. | Restored the lowercase path; HTTP 200. |
| Missing width and height | Under Slow 3G, existing CSS prevented movement. With its aspect-ratio rule removed and the delayed image request triggered manually, the caption moved down 314.42 px. | Restored the dimensions; 0 px movement. |
| Unmuted autoplay | Video stayed paused at 0 seconds. A diagnostic play() call logged NotAllowedError because the user had not interacted with the page. | Removed autoplay and retained controls. |
| Invalid VTT timestamp | Changing the first timestamp's period to a comma removed the first cue; only three cues remained. | Restored the period; all four cues loaded and the first caption appeared during muted playback. |

The test changes were reversed. The original gallery, video and captions remain functional.

Week 13 Lesson 2 - Task 3: Weigh the Cost Challenge

Network Comparison

Both hosted versions were measured with Edge DevTools Protocol using fresh browser profiles, disabled cache, Slow 3G emulation (2,000 ms latency and 50,000 bytes/s download and upload), and a 1200 x 850 viewport. Both displayed the same 15 student records.

| Measurement | Original Week 10 | Bootstrap + Alpine |
|---|---:|---:|
| Requests | 5 | 10 |
| Total transferred | 24,363 bytes | 92,984 bytes |
| Application resources only | 2,639 bytes | 72,425 bytes |
| Load time | 5.060 s | 7.285 s |

The transferred totals include all recorded HTTP requests, including Cloudflare scripts and the missing favicon (404). The application-only totals exclude those hosting and favicon requests. Load time is the browser's load event time, not the last network request. These are single cold-load measurements on each hosted page.

Recommendation

For my student list, Bootstrap made the layout easier to build and maintain. I gained responsive cards, consistent buttons, validation alerts, and focus styling without writing every component myself. Alpine also improved searching because the list updates without another page request. However, these improvements have a cost. On Slow 3G, the original page transferred 24,363 bytes and loaded in 5.060 seconds, while the new version transferred 92,984 bytes and loaded in 7.285 seconds. Both totals include hosting overhead, and the new version also includes Alpine, so Bootstrap is not responsible for the entire increase. For this simple page, handwritten CSS would probably be enough. I would keep Bootstrap for my capstone if it needs many forms and consistent components across multiple pages. Otherwise, I would prefer a smaller custom stylesheet and only include JavaScript where needed. I would measure performance again on actual mobile devices before making my final decision.

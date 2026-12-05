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

Week 13 Lesson 1 - Task 1: A Gallery That Respects the User Core

I created a gallery of six Filipino dishes with meaningful alt text, width and height attributes, and lazy loading except for the first image.

I resized the original images, converted them to WebP, and compressed them to reduce their file sizes.

**Network Comparison**

| Measurement | Before | After |
|---|---:|---:|
| Image requests | 6 | 6 |
| Image weight | 9,597 KB | 251 KB |
| Total transferred | 9,635 KB | 289 KB |
| Load time | 428 ms | 92 ms |
| Image format | JPEG | WebP |

I reduced the gallery's image weight from 9.597 MB to 251 KB, a reduction of approximately 97.38%.

**Responsive Image Test**

| Viewport | Selected image |
|---|---|
| Desktop | pares-1200.webp |
| Narrow window | pares-800.webp |
| Mobile | pares-400.webp |

The width and height attributes reserve space for the images, preventing layout shift during the tested reloads.
Weeks 13-14 - Task 1: Responsive Image Gallery Core

My gallery continues the Diwata Pares theme with six Filipino dishes: beef pares, fried chicken, chicken adobo, lumpia, pancit and leche flan.

All six images have meaningful alt text, loading="lazy", width and height attributes, and local WebP files. The beef pares image uses srcset with 400w and 800w variants and a sizes attribute that describes its display width. The layout uses CSS Grid with one, two or three columns depending on the viewport.

| Browser viewport | Columns | Images loaded | Selected pares source |
|---|---:|---:|---|
| 390 px, DPR 1 | 1 | 6 | pares-400.webp |
| 768 px, DPR 1 | 2 | 6 | pares-400.webp |
| 1200 px, DPR 1 | 3 | 6 | pares-400.webp |
| 1200 px, DPR 2 | 3 | 6 | pares-800.webp |



Weeks 13-14 - Task 2: Draw on a Canvas Core

The canvas section below my gallery uses the 2D context to draw a brown rectangle with fillRect() and a gold circle with beginPath(), arc() and fill(). The Change Color button switches the circle between gold and green. clearRect() clears the previous drawing before it is redrawn.

| Test | Result |
|---|---|
| Rectangle and circle | Both drawn correctly |
| Change Color | Gold to green, then back to gold |
| Rectangle after color change | Unchanged |
| Accessible description | Updates with the circle color |
| Mobile viewport (390 px) | No horizontal overflow |
| JavaScript exceptions | None |



Weeks 13-14 - Task 3: Hand-write an SVG Icon Challenge

My Diwata Pares header logo uses inline SVG with a circle, rectangles and text. The viewBox keeps the graphic proportional when it is resized. CSS fill colors change from brown to green on hover and keyboard focus.

| Test | Result |
|---|---|
| Circle, rectangles and text | Displayed correctly |
| Mouse hover | Brown to green |
| Mouse leaves logo | Returns to brown |
| Keyboard focus | Changes to green |
| Mobile viewport (390 px) | No horizontal overflow |

The logo includes a title and description for accessibility. Tasks 1-3 are combined in index.html, with the original gallery section unchanged. The SVG is in the header and the canvas is below the gallery.


Weeks 13-14 - Task 4: Rebuild It in Bootstrap, Then Price the Decision Core

The original page is unchanged. The Bootstrap version is in bootstrap/index.html, with Bootstrap 5.3.3 CSS and bundle JavaScript saved in vendor/. The copy uses a container, a row with g-3 gutters, and col-12 col-md-6 col-lg-4 for each dish.

Both versions display six lazy-loaded images, the SVG logo and the working canvas. The layouts were checked at 390, 768 and 1200 px, with one, two and three columns respectively. Bootstrap uses its standard 768 and 992 px breakpoints instead of the original 600 and 900 px breakpoints.

Network comparison

Microsoft Edge DevTools Protocol network measurement, cache disabled, fresh browser profile for each page, 1200 x 1440 viewport at DPR 1. Slow 3G settings: 400 kbps download and upload, 2000 ms emulated latency. Both pages were scrolled to the bottom and back after the load event to ensure all six lazy images loaded.

| Version | Requests | Transferred bytes | Load time | Finish time (all requests) |
|---|---:|---:|---:|---:|
| Original CSS | 11 | 311,194 | 4.890 s | 13.596 s |
| Bootstrap 5.3.3 | 13 | 626,234 | 10.814 s | 19.511 s |

The transferred byte totals come from completed network requests, including response headers. Load time is the browser load event; finish time includes the lazy-loaded images. These are individual measured runs, not averages.

Evidence: evidence/Bootstrap Network Results.json, evidence/Original Slow 3G.png and evidence/Bootstrap Slow 3G.png.

Framework trade-off

Bootstrap made the gallery easier to organize because the container, row, gutters and column classes replaced my handwritten grid and its responsive media queries. I kept custom CSS for the colors, image cropping, SVG logo and canvas so the page still looked like Diwata Pares. The local Bootstrap files also worked with internet requests blocked. However, the network measurements show that the framework increased transferred data by 315,040 bytes and the load time by 5.924 seconds. The extra CSS and JavaScript are expensive for a simple gallery, especially on a slow connection. I would keep the original CSS for this small website because it is lighter and already meets the requirements. For a larger project with many pages, forms and repeated components, Bootstrap could save development time and make layouts more consistent. I would still measure its performance and only keep the framework if those benefits justified the additional download cost.

Bootstrap release: https://github.com/twbs/bootstrap/releases/tag/v5.3.3 (MIT license included in vendor/LICENSE.txt).

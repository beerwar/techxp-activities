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

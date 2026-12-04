Weeks 13-14 - Task 1: Responsive Image Gallery Core

My gallery continues the Diwata Pares theme with six Filipino dishes: beef pares, fried chicken, chicken adobo, lumpia, pancit and leche flan.

All six images have meaningful alt text, loading="lazy", width and height attributes, and local WebP files. The beef pares image uses srcset with 400w and 800w variants and a sizes attribute that describes its display width. The layout uses CSS Grid with one, two or three columns depending on the viewport.

| Browser viewport | Columns | Images loaded | Selected pares source |
|---|---:|---:|---|
| 390 px, DPR 1 | 1 | 6 | pares-400.webp |
| 768 px, DPR 1 | 2 | 6 | pares-400.webp |
| 1200 px, DPR 1 | 3 | 6 | pares-400.webp |
| 1200 px, DPR 2 | 3 | 6 | pares-800.webp |


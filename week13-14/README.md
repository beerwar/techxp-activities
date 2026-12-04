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


Weeks 13-14 - Task 5: Build One Feature with an Assistant, and Keep What You Rejected Core

The gallery now has a live dish-name search. The JavaScript reads the existing card headings, removes surrounding spaces and matches without regard to case. The filter hides unmatched cards and displays the number of matches or a no-results message. Clearing the search restores the six dishes.

| Search | Expected result | Actual result |
|---|---|---|
| CHICKEN | Two chicken dishes | Pass |
| pares (with surrounding spaces) | Beef Pares | Pass |
| pizza | No dishes found | Pass |
| <script> (literal text) | No dishes found, no execution | Pass |
| Empty search | All six dishes | Pass |
| flan at 390 px | Leche Flan, no horizontal overflow | Pass |

The original image attributes, canvas button, SVG hover and responsive grid remain functional. The Bootstrap comparison copy is unchanged.

Evidence: evidence/Filter All.png, evidence/Filter Chicken.png, evidence/Filter No Results.png, evidence/Filter Mobile.png and evidence/Filter Test Results.json.

Prepared prompt (Task 5)

Prepared during the assistant-assisted build:

Add a live, case-insensitive dish-name filter to my existing Diwata Pares gallery. The stack is HTML5 (HTML Living Standard), CSS and vanilla JavaScript (ES2015+), running in a browser with XAMPP Apache for local testing. Bootstrap 5.3.3 is used only in the separate Task 4 comparison copy. Do not edit that copy.

Here is an excerpt of the actual gallery markup, with unrelated image and attribution details omitted:

```html
<section class="gallery" aria-label="Filipino dishes">
    <figure>
        ...
        <figcaption>
            <h2>Beef Pares</h2>
            ...
        </figcaption>
    </figure>
</section>
```

Use only the six existing example dish labels. No personal data, records, remote APIs, libraries, dependencies or network requests. Filter on input, ignore uppercase/lowercase and outer spaces, hide nonmatching cards, count matches, show a no-results message, and restore every card when cleared. Preserve the images, srcset, alt text, original responsive grid, canvas and SVG logo. Use a labeled input, accessible status, separate js/gallery.js, four-space indentation, spaced blocks and explicit braces. Explain each API and suggest one optional enhancement for review.

Feature implementation and rejected suggestion

Use a search input with an input listener. Read the heading from each existing figure and normalize the input and heading using trim() and toLowerCase(). Use includes() to match names and hidden to hide nonmatching figures. Update a role=status message through textContent. This avoids reconstructing the DOM or interpreting typed text as HTML.

Optional enhancement suggested: debounce the input listener by 300 ms using setTimeout() and clearTimeout() for an expensive search.

```javascript
let searchTimer;

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(filterDishes, 300);
});
```

The optional 300 ms debounce was not used. Filtering six local cards is inexpensive, so immediate filtering avoids unnecessary delay and timer state. The accepted version registers filterDishes directly. This implementation decision was made during the assistant-assisted build and is subject to student review.

The accepted JavaScript is in js/gallery.js.

API documentation check

| Function, property, event or option | Documentation checked | Status |
|---|---|---|
| document.querySelector() | https://developer.mozilla.org/en-US/docs/Web/API/Document/querySelector | Verified |
| document.querySelectorAll() | https://developer.mozilla.org/en-US/docs/Web/API/Document/querySelectorAll | Verified |
| card.querySelector() | https://developer.mozilla.org/en-US/docs/Web/API/Element/querySelector | Verified |
| HTMLInputElement.value | https://developer.mozilla.org/en-US/docs/Web/API/HTMLInputElement/value | Verified |
| String.trim() | https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/trim | Verified |
| String.toLowerCase() | https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/toLowerCase | Verified |
| String.includes() | https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Global_Objects/String/includes | Verified |
| Node.textContent | https://developer.mozilla.org/en-US/docs/Web/API/Node/textContent | Verified |
| HTMLElement.hidden | https://developer.mozilla.org/en-US/docs/Web/API/HTMLElement/hidden | Verified |
| NodeList.length | https://developer.mozilla.org/en-US/docs/Web/API/NodeList/length | Verified |
| for...of over NodeList | https://developer.mozilla.org/en-US/docs/Web/JavaScript/Reference/Statements/for...of | Verified |
| addEventListener(), input event | https://developer.mozilla.org/en-US/docs/Web/API/EventTarget/addEventListener ; https://developer.mozilla.org/en-US/docs/Web/API/Element/input_event | Verified |
| type=search, autocomplete=off | https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/search ; https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input | Verified |
| role=status | https://www.w3.org/TR/wai-aria-1.2/#status | Verified |
| script src and defer | https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/script | Verified |
| setTimeout(), clearTimeout() (rejected) | https://developer.mozilla.org/en-US/docs/Web/API/Window/setTimeout ; https://developer.mozilla.org/en-US/docs/Web/API/Window/clearTimeout | Verified, not shipped |

String methods also appear in the ECMAScript specification: https://tc39.es/ecma262/2026/multipage/text-processing.html. Browser DOM and HTML standards: https://dom.spec.whatwg.org/ and https://html.spec.whatwg.org/.

No unfound API names. filterDishes() is a project-defined function. .gallery, .gallery-filter, #dish-search and #filter-status are local selectors, not framework classes. The filter uses the browser's native hidden attribute; existing figure rules do not override display.

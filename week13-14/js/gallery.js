const searchInput = document.querySelector("#dish-search");
const dishCards = document.querySelectorAll(".gallery figure");
const filterStatus = document.querySelector("#filter-status");

function filterDishes() {
    const searchTerm = searchInput.value.trim().toLowerCase();
    let visibleCount = 0;

    for (const card of dishCards) {
        const dishName = card.querySelector("h2").textContent.trim().toLowerCase();
        const matches = dishName.includes(searchTerm);

        card.hidden = !matches;

        if (matches) {
            visibleCount++;
        }
    }

    if (visibleCount === 0) {
        filterStatus.textContent = "No dishes found.";
    } else {
        filterStatus.textContent = "Showing " + visibleCount + " of " + dishCards.length + " dishes.";
    }
}

searchInput.addEventListener("input", filterDishes);

filterDishes();

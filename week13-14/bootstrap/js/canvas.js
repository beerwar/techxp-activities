const canvas = document.querySelector("#drawing");
const ctx = canvas.getContext("2d");
const button = document.querySelector("#change-color");
const status = document.querySelector("#drawing-status");

let alternate = false;

function drawShapes() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = "#54251d";
    ctx.fillRect(30, 50, 140, 100);

    ctx.beginPath();
    ctx.arc(265, 100, 50, 0, Math.PI * 2);
    ctx.fillStyle = alternate ? "#198754" : "#eab676";
    ctx.fill();

    const color = alternate ? "green" : "gold";
    canvas.setAttribute("aria-label", "A brown rectangle beside a " + color + " circle");
    canvas.textContent = "A brown rectangle beside a " + color + " circle.";
    status.textContent = "Circle color: " + color;
}

if (ctx) {
    drawShapes();
    button.addEventListener("click", () => {
        alternate = !alternate;
        drawShapes();
    });
} else {
    button.disabled = true;
    status.textContent = "Canvas is not supported in this browser.";
}

const canvas = document.querySelector("#orders");
const ctx = canvas.getContext("2d");
const button = document.querySelector("#redraw");

const chart = document.querySelector("#orders-svg");
const bars = document.querySelector("#order-bars");
const selection = document.querySelector("#selected-bar");

let orders = [45, 80, 60, 95, 35];

function drawCanvas() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = "#54251d";
    ctx.fillRect(16, 12, 48, 30);

    ctx.strokeStyle = "#54251d";
    ctx.lineWidth = 2;
    ctx.strokeRect(84, 12, 48, 30);

    ctx.beginPath();
    ctx.arc(175, 27, 16, 0, Math.PI * 2);
    ctx.fillStyle = "#eab676";
    ctx.fill();

    ctx.beginPath();
    ctx.moveTo(220, 43);
    ctx.lineTo(240, 10);
    ctx.lineTo(260, 43);
    ctx.closePath();
    ctx.fillStyle = "#196438";
    ctx.fill();

    ctx.fillStyle = "#54251d";
    ctx.font = "16px system-ui";
    ctx.textAlign = "center";
    ctx.fillText("Orders per day", canvas.width / 2, 78);

    const columnWidth = canvas.width / orders.length;
    const barWidth = 30;

    orders.forEach((value, index) => {
        const center = columnWidth * (index + 0.5);
        const top = canvas.height - value;

        ctx.fillStyle = "#196438";
        ctx.fillRect(center - barWidth / 2, top, barWidth, value);

        ctx.fillStyle = "#54251d";
        ctx.fillText(value, center, top - 5);
    });

    canvas.setAttribute("aria-label", "Shapes and five daily order counts: " + orders.join(", "));
}

if (ctx) {
    drawCanvas();
}

function drawSvg() {
    const chartHeight = chart.viewBox.baseVal.height;
    const columnWidth = chart.viewBox.baseVal.width / orders.length;
    const barWidth = 30;

    bars.replaceChildren();
    selection.textContent = "Click a bar to see its value.";

    orders.forEach((value, index) => {
        const center = columnWidth * (index + 0.5);
        const top = chartHeight - value;
        const message = "Bar " + (index + 1) + ": " + value + " orders";

        const bar = document.createElementNS(chart.namespaceURI, "rect");
        bar.setAttribute("x", center - barWidth / 2);
        bar.setAttribute("y", top);
        bar.setAttribute("width", barWidth);
        bar.setAttribute("height", value);
        bar.setAttribute("role", "button");
        bar.setAttribute("tabindex", "0");
        bar.setAttribute("aria-label", message);

        bar.addEventListener("click", () => {
            selection.textContent = message;
        });

        bar.addEventListener("keydown", (event) => {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                selection.textContent = message;
            }
        });

        const label = document.createElementNS(chart.namespaceURI, "text");
        label.setAttribute("x", center);
        label.setAttribute("y", top - 5);
        label.setAttribute("text-anchor", "middle");
        label.textContent = value;

        bars.append(bar, label);
    });
}

drawSvg();

button.addEventListener("click", () => {
    orders = orders.map(() => Math.floor(Math.random() * 100) + 1);

    if (ctx) {
        drawCanvas();
    }

    drawSvg();
});

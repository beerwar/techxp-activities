
let students = [];
let nextStudentId = 6;
let currentFilter = "all";

const list = document.querySelector("#list");
const form = document.querySelector("#add-form");
const message = document.querySelector("#message");
const status = document.querySelector("#status");
const refreshButton = document.querySelector("#refreshButton");

function render(rows) {
    list.textContent = "";

    rows.forEach(student => {
        const li = document.createElement("li");
        const name = document.createElement("span");
        const deleteButton = document.createElement("button");

        name.textContent = `${student.name} — ${student.score}%`;

        if (student.score < 75) {
            li.classList.add("failing");
        }

        deleteButton.type = "button";
        deleteButton.textContent = "Delete";
        deleteButton.dataset.id = student.id;

        li.append(name, deleteButton);
        list.appendChild(li);
    });
}

function renderCurrentList() {
    if (currentFilter === "passing") {
        render(students.filter(student => student.score >= 75));
    } else {
        render(students);
    }
}

document.querySelector("#showAll").addEventListener("click", () => {
    currentFilter = "all";
    renderCurrentList();
});

document.querySelector("#showPassing").addEventListener("click", () => {
    currentFilter = "passing";
    renderCurrentList();
});

form.addEventListener("submit", (e) => {
    e.preventDefault();

    const nameInput = form.elements.namedItem("name");
    const scoreInput = form.elements.namedItem("score");

    const name = nameInput.value.trim();
    const score = Number(scoreInput.value);

    if (!name) {
        message.textContent = "Name is required.";
        return;
    }

    if (
        scoreInput.value.trim() === "" ||
        Number.isNaN(score) ||
        score < 0 ||
        score > 100
    ) {
        message.textContent = "Enter a valid score between 0 and 100.";
        return;
    }

    students.push({
        id: nextStudentId,
        name,
        score,
        section: "3-A"
    });

    nextStudentId++;

    message.textContent = "Student added successfully.";
    currentFilter = "all";
    renderCurrentList();
    form.reset();
});

list.addEventListener("click", (e) => {
    const deleteButton = e.target.closest("button[data-id]");

    if (!deleteButton) {
        return;
    }

    const studentId = Number(deleteButton.dataset.id);
    const studentIndex = students.findIndex(student => student.id === studentId);

    if (studentIndex !== -1) {
        students.splice(studentIndex, 1);
        renderCurrentList();
    }
});

async function loadStudents() {
    status.textContent = "Loading…";
    refreshButton.disabled = true;

    try {
        const response = await fetch("students.json");

        if (!response.ok) {
            throw new Error(`Request failed: ${response.status}`);
        }

        const data = await response.json();

        students = data;
        renderCurrentList();

        if (data.length === 0) {
            status.textContent = "No students yet.";
        } else {
            status.textContent = "";
        }

    } catch (error) {
        console.error(error);
        status.textContent = "Couldn't load the student list. Please try again.";

    } finally {
        refreshButton.disabled = false;
    }
}

refreshButton.addEventListener("click", loadStudents);

loadStudents();

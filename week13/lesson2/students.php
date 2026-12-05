<?php
require __DIR__ . "/db.php";

$allowed = [
    "name" => "full_name",
    "email" => "email",
    "year" => "year_level",
];

$key = $_GET["sort"] ?? "name";
if (!is_string($key) || !array_key_exists($key, $allowed)) {
    $key = "name";
}

$col = $allowed[$key];
$dir = ($_GET["dir"] ?? "") === "desc" ? "DESC" : "ASC";
$q = $_GET["q"] ?? "";
$q = is_string($q) ? trim($q) : "";
$orderBy = "ORDER BY $col $dir";

if ($q !== "") {
    $stmt = $pdo->prepare(
        "SELECT id, full_name, email, year_level FROM {$tablePrefix}students
         WHERE full_name LIKE ? $orderBy"
    );
    $stmt->execute(["%" . $q . "%"]);
    $students = $stmt->fetchAll();
} else {
    $students = $pdo->query(
        "SELECT id, full_name, email, year_level FROM {$tablePrefix}students $orderBy"
    )->fetchAll();
}

function sortUrl(string $key, string $currentKey, string $currentDir, string $q): string {
    $next = ($key === $currentKey && $currentDir === "ASC") ? "desc" : "asc";
    return "students.php?" . http_build_query([
        "sort" => $key,
        "dir" => $next,
        "q" => $q,
    ]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=2">
</head>

<body>
    <main class="container py-4">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="mb-0">Students</h1>
            <a class="btn btn-primary" href="add-student.php">Add a student</a>
        </header>

        <?php if (isset($_GET["deleted"])): ?>
            <p class="alert alert-success" role="status">Student deleted.</p>
        <?php endif; ?>

        <form method="get" class="row g-2 align-items-end mb-3">
            <div class="col-12 col-md-8">
                <label for="q" class="form-label">Search by name</label>
                <input
                    type="search"
                    id="q"
                    name="q"
                    class="form-control"
                    value="<?= htmlspecialchars($q) ?>"
                >
            </div>
            <input type="hidden" name="sort" value="<?= htmlspecialchars($key) ?>">
            <input type="hidden" name="dir" value="<?= strtolower($dir) ?>">
            <div class="col-auto">
                <button class="btn btn-primary">Search</button>
            </div>
            <div class="col-auto">
                <a class="btn btn-outline-secondary" href="students.php">Show all</a>
            </div>
        </form>

        <nav class="d-flex flex-wrap gap-3 mb-4" aria-label="Sort students">
            <span>Sort by:</span>
            <?php foreach ($allowed as $k => $column): ?>
                <a href="<?= htmlspecialchars(sortUrl($k, $key, $dir, $q)) ?>">
                    <?= ucfirst($k) ?>
                    <?php if ($k === $key): ?>
                        <span aria-label="<?= $dir === "ASC" ? "ascending" : "descending" ?>">
                            <?= $dir === "ASC" ? "&uarr;" : "&darr;" ?>
                        </span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if (!$students): ?>
            <p>No students match "<?= htmlspecialchars($q) ?>".</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($students as $student): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="card h-100">
                            <div class="card-body d-flex flex-column">
                                <h2 class="card-title h5"><?= htmlspecialchars($student["full_name"]) ?></h2>
                                <p class="student-email mb-2"><?= htmlspecialchars($student["email"]) ?></p>
                                <p>Year level: <?= (int)$student["year_level"] ?></p>

                                <div class="student-actions">
                                    <a class="btn btn-primary" href="student.php?id=<?= (int)$student["id"] ?>">View</a>
                                    <a class="btn btn-outline-secondary" href="edit-student.php?id=<?= (int)$student["id"] ?>">Edit</a>
                                    <form
                                        method="post"
                                        action="delete-student.php"
                                        onsubmit="return confirm('Delete this student and their enrolments?');"
                                    >
                                        <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
                                        <button class="btn btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
</body>
</html>

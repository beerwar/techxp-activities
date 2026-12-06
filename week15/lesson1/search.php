<?php
require __DIR__ . "/../includes/csp.php";
require __DIR__ . "/../../week10/db.php";

$q = $_GET["q"] ?? "";
$q = is_string($q) ? trim($q) : "";

$stmt = $pdo->prepare(
    "SELECT full_name, year_level FROM students WHERE full_name = ? ORDER BY full_name"
);
$stmt->execute([$q]);
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Week 15 - Student Search</title>
</head>
<body>
    <h1>Student Search</h1>

    <form method="get">
        <label>Full name
            <input name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, "UTF-8") ?>">
        </label>
        <button>Search</button>
    </form>

    <p>Results: <?= count($students) ?></p>

    <?php if (!$students): ?>
        <p>No students found.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Year Level</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?= htmlspecialchars($student["full_name"], ENT_QUOTES, "UTF-8") ?></td>
                        <td><?= (int)$student["year_level"] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>

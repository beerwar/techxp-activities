<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT id, full_name, email, year_level FROM {$tablePrefix}students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
  http_response_code(404);
  exit("No such student.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($student["full_name"]) ?></title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>
    <main class="container py-4">
        <div class="form-panel card mx-auto">
            <div class="card-body p-4">
                <h1 class="h3 mb-4"><?= htmlspecialchars($student["full_name"]) ?></h1>
                <p>Email: <?= htmlspecialchars($student["email"]) ?></p>
                <p>Year level: <?= (int)$student["year_level"] ?></p>

                <div class="student-actions mb-3">
                    <a class="btn btn-primary" href="edit-student.php?id=<?= (int)$student["id"] ?>">Edit</a>
                    <form
                        method="post"
                        action="delete-student.php"
                        onsubmit="return confirm('Delete this student and their enrolments?');"
                    >
                        <input type="hidden" name="id" value="<?= (int)$student["id"] ?>">
                        <button class="btn btn-outline-danger">Delete</button>
                    </form>
                </div>
                <a href="students.php">Back to the list</a>
            </div>
        </div>
    </main>

    <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
</body>
</html>

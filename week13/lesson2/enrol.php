
<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $studentId = (int)($_POST["student_id"] ?? 0);
  $subjectId = (int)($_POST["subject_id"] ?? 0);

  try {
    $pdo->beginTransaction();

    $pdo->prepare("INSERT INTO {$tablePrefix}enrollments (student_id, subject_id) VALUES (?, ?)")
        ->execute([$studentId, $subjectId]);

    $upd = $pdo->prepare(
      "UPDATE {$tablePrefix}subjects SET slots_left = slots_left - 1 WHERE id = ? AND slots_left > 0"
    );

    $upd->execute([$subjectId]);

    if ($upd->rowCount() === 0) {
      throw new RuntimeException("No free slots");
    }

    $pdo->commit();
    header("Location: enrol.php?done=1");
    exit;

  } catch (Throwable $e) {
    if ($pdo->inTransaction()) {
      $pdo->rollBack();
    }

    $code = ($e instanceof PDOException) ? ($e->errorInfo[1] ?? 0) : 0;

    if ($code == 1062) {
      $errors[] = "That student is already enrolled in that subject.";
    } elseif ($code == 1452) {
      $errors[] = "Choose a valid student and subject.";
    } elseif ($e instanceof RuntimeException) {
      $errors[] = "That subject has no free slots.";
    } else {
      error_log($e->getMessage());
      $errors[] = "Could not enrol. Please try again.";
    }
  }
}

$students = $pdo->query("SELECT id, full_name FROM {$tablePrefix}students ORDER BY full_name")->fetchAll();
$subjects = $pdo->query("SELECT id, code, title, slots_left FROM {$tablePrefix}subjects ORDER BY code")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrol</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>
    <main class="container py-4">
        <div class="form-panel card mx-auto">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Enrol a student</h1>

                <?php if (isset($_GET["done"])): ?>
                    <div class="alert alert-success" role="status">Enrolled.</div>
                <?php endif; ?>

                <?php foreach ($errors as $err): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">Student</label>
                        <select id="student_id" name="student_id" class="form-select">
                            <?php foreach ($students as $student): ?>
                                <option value="<?= (int)$student["id"] ?>"><?= htmlspecialchars($student["full_name"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Subject</label>
                        <select id="subject_id" name="subject_id" class="form-select">
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= (int)$subject["id"] ?>">
                                    <?= htmlspecialchars($subject["code"] . " - " . $subject["title"]) ?>
                                    (<?= (int)$subject["slots_left"] ?> slots left)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button class="btn btn-primary">Enrol</button>
                    <a class="btn btn-outline-secondary" href="students.php">Back to students</a>
                </form>
            </div>
        </div>
    </main>

    <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
</body>
</html>

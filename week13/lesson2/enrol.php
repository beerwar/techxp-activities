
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
  <meta charset="utf-8">
  <title>Enrol</title>
</head>
<body>
  <h1>Enrol a student</h1>

  <?php if (isset($_GET["done"])): ?>
    <p>Enrolled.</p>
  <?php endif; ?>

  <?php foreach ($errors as $err): ?>
    <p><?= htmlspecialchars($err) ?></p>
  <?php endforeach; ?>

  <form method="post">
    <p>
      <label>Student
        <select name="student_id">
          <?php foreach ($students as $s): ?>
            <option value="<?= (int)$s["id"] ?>">
              <?= htmlspecialchars($s["full_name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
    </p>

    <p>
      <label>Subject
        <select name="subject_id">
          <?php foreach ($subjects as $sub): ?>
            <option value="<?= (int)$sub["id"] ?>">
              <?= htmlspecialchars($sub["code"] . " - " . $sub["title"]) ?>
              (<?= (int)$sub["slots_left"] ?> slots left)
            </option>
          <?php endforeach; ?>
        </select>
      </label>
    </p>

    <button>Enrol</button>
  </form>

  <p><a href="students.php">Back to students</a></p>
</body>
</html>

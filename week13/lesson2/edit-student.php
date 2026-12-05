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

$errors = [];
$name   = $student["full_name"];
$email  = $student["email"];
$year   = (int)$student["year_level"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim($_POST["full_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $year  = (int)($_POST["year_level"] ?? 0);

  if ($name === "") {
    $errors[] = "Name is required.";
  } elseif (mb_strlen($name) > 120) {
    $errors[] = "Name must be 120 characters or fewer.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email.";
  } elseif (mb_strlen($email) > 120) {
    $errors[] = "Email must be 120 characters or fewer.";
  }
  if ($year < 1 || $year > 6) {
    $errors[] = "Year level must be between 1 and 6.";
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        "UPDATE {$tablePrefix}students SET full_name = ?, email = ?, year_level = ? WHERE id = ?"
      );
      $stmt->execute([$name, $email, $year, $id]);

      header("Location: student.php?id=" . $id);       // Post/Redirect/Get
      exit;

    } catch (PDOException $e) {
      if (($e->errorInfo[1] ?? 0) == 1062) {
        $errors[] = "That email is already registered.";
      } else {
        error_log($e->getMessage());
        $errors[] = "Could not save. Please try again.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Edit student</title></head>
<body>
  <h1>Edit student</h1>

  <?php if ($errors): ?>
    <ul>
      <?php foreach ($errors as $err): ?>
        <li><?= htmlspecialchars($err) ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post">
    <p><label>Name <input name="full_name" value="<?= htmlspecialchars($name) ?>"></label></p>
    <p><label>Email <input name="email" value="<?= htmlspecialchars($email) ?>"></label></p>
    <p><label>Year level
      <input type="number" name="year_level" min="1" max="6" value="<?= (int)$year ?>">
    </label></p>
    <button>Save changes</button>
    <a href="student.php?id=<?= (int)$id ?>">Cancel</a>
  </form>
</body>
</html>
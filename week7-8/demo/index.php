<?php
require __DIR__ . "/db.php";

$errors = [];
$name   = "";
$email  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim($_POST["name"] ?? "");
  $email = trim($_POST["email"] ?? "");

  if ($name === "") {
    $errors[] = "Name is required.";
  } elseif (mb_strlen($name) > 100) {
    $errors[] = "Name must be 100 characters or fewer.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email.";
  } elseif (mb_strlen($email) > 150) {
    $errors[] = "Email must be 150 characters or fewer.";
  }

  if (!$errors) {
    $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
    $stmt->execute([$name, $email]);

    header("Location: index.php?saved=1");     // Post/Redirect/Get: a refresh won't re-insert
    exit;
  }
}

$students = $pdo->query("SELECT id, name, email FROM students ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Students</title></head>
<body>
  <h1>Add a student</h1>

  <?php if (isset($_GET["saved"])): ?>
    <p>Saved.</p>
  <?php endif; ?>

  <?php foreach ($errors as $err): ?>
    <p><?= htmlspecialchars($err) ?></p>
  <?php endforeach; ?>

  <form method="post">
    <p><label>Name <input name="name" value="<?= htmlspecialchars($name) ?>"></label></p>
    <p><label>Email <input name="email" value="<?= htmlspecialchars($email) ?>"></label></p>
    <button>Save</button>
  </form>

  <h2>All students</h2>
  <?php if (!$students): ?>
    <p>No students yet.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($students as $s): ?>
        <li><?= htmlspecialchars($s["name"]) ?> (<?= htmlspecialchars($s["email"]) ?>)</li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>
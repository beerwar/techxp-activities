<?php
require __DIR__ . "/db.php";

$students = $pdo->query(
  "SELECT id, full_name, email, year_level
     FROM students
     ORDER BY full_name"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Students</title></head>
<body>
  <h1>Students</h1>

  <?php if (!$students): ?>
    <p>No students yet.</p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr><th>Name</th><th>Email</th><th>Year</th><th></th></tr>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s["full_name"]) ?></td>
          <td><?= htmlspecialchars($s["email"]) ?></td>
          <td><?= (int)$s["year_level"] ?></td>
          <td><a href="student.php?id=<?= (int)$s["id"] ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
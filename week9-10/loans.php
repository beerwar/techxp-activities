<?php
require __DIR__ . "/db.php";

$stmt = $pdo->prepare(
  "SELECT m.name, l.book_title, l.due_date
     FROM loans l
     JOIN members m ON m.id = l.member_id
    WHERE l.due_date >= ?
 ORDER BY m.name, l.due_date"
);
$stmt->execute(["2026-01-01"]);
$loans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Loans</title></head>
<body>
  <h1>Library loans</h1>
  <?php if (!$loans): ?>
    <p>No loans found.</p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr><th>Member</th><th>Book</th><th>Due</th></tr>
      <?php foreach ($loans as $l): ?>
        <tr>
          <td><?= htmlspecialchars($l["name"]) ?></td>
          <td><?= htmlspecialchars($l["book_title"]) ?></td>
          <td><?= htmlspecialchars($l["due_date"]) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
<?php
require __DIR__ . "/auth.php";     
require __DIR__ . "/db.php";

$q = trim($_GET["q"] ?? "");

if ($q !== "") {
  $stmt = $pdo->prepare(
    "SELECT id, full_name, email, year_level FROM students
      WHERE full_name LIKE ?
      ORDER BY full_name"
  );
  $stmt->execute(["%" . $q . "%"]);
  $students = $stmt->fetchAll();
} else {
  $students = $pdo->query(
    "SELECT id, full_name, email, year_level
       FROM students
       ORDER BY full_name"
  )->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Students</title></head>
<body>
  <h1>Students</h1>
    
  <?php if (isset($_GET["deleted"])): ?>
    <p>Student deleted.</p>
  <?php endif; ?>

  <form method="get">
    <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search by name">
    <button>Search</button>
  </form>

  <p><a href="add-student.php">Add a student</a></p>

  <?php if (!$students): ?>
    <p>No students match “<?= htmlspecialchars($q) ?>”.
       <a href="students.php">Show all</a></p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr><th>Name</th><th>Email</th><th>Year</th><th>Actions</th></tr>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s["full_name"]) ?></td>
          <td><?= htmlspecialchars($s["email"]) ?></td>
          <td><?= (int)$s["year_level"] ?></td>
          <td>
            <a href="student.php?id=<?= (int)$s["id"] ?>">View</a>
            <a href="edit-student.php?id=<?= (int)$s["id"] ?>">Edit</a>
            <form method="post" action="delete-student.php" style="display:inline"
                  onsubmit="return confirm('Delete this student and their enrolments?');">
              <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
              <button>Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
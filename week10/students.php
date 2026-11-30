
<?php
require __DIR__ . "/db.php";

$allowed = [
  "name"  => "full_name",
  "email" => "email",
  "year"  => "year_level",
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
    "SELECT id, full_name, email, year_level FROM students
      WHERE full_name LIKE ? $orderBy"
  );
  $stmt->execute(["%" . $q . "%"]);
  $students = $stmt->fetchAll();
} else {
  $students = $pdo->query(
    "SELECT id, full_name, email, year_level FROM students $orderBy"
  )->fetchAll();
}

function sortUrl(string $key, string $currentKey, string $currentDir, string $q): string {
  $next = ($key === $currentKey && $currentDir === "ASC") ? "desc" : "asc";
  return "students.php?" . http_build_query(["sort" => $key, "dir" => $next, "q" => $q]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Students</title>
</head>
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
      <a href="students.php">Show all</a>
    </p>
  <?php else: ?>
    <table border="1" cellpadding="6">
      <tr>
        <?php foreach ($allowed as $k => $c): ?>
          <th>
            <a href="<?= htmlspecialchars(sortUrl($k, $key, $dir, $q)) ?>"><?= ucfirst($k) ?></a>
            <?= $k === $key ? ($dir === "ASC" ? "▲" : "▼") : "" ?>
          </th>
        <?php endforeach; ?>
        <th>Actions</th>
      </tr>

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

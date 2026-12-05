<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    http_response_code(403);
    echo "Access denied. Please log in.";
    exit;
}

$pdo = new PDO(
    "mysql:host=localhost;dbname=school;charset=utf8mb4",
    "root",
    ""
);

$limit = 10;
$page = max(1, (int)($_GET['page'] ?? 1));

$total = (int)$pdo->query("SELECT COUNT(*) FROM students")
                  ->fetchColumn();

$totalPages = max(1, (int)ceil($total / $limit));
$page = min($page, $totalPages);
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare(
    "SELECT id, name, email FROM students
     ORDER BY id ASC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List</title>
</head>
<body>

<h1>Student List</h1>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= (int)$student['id'] ?></td>
                <td><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$students): ?>
            <tr>
                <td colspan="3">No students found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<p>Page <?= $page ?> of <?= $totalPages ?></p>

<?php if ($page > 1): ?>
    <a href="?page=<?= $page - 1 ?>">Previous</a>
<?php endif; ?>

<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <?php if ($i === $page): ?>
        <strong><?= $i ?></strong>
    <?php else: ?>
        <a href="?page=<?= $i ?>"><?= $i ?></a>
    <?php endif; ?>
<?php endfor; ?>

<?php if ($page < $totalPages): ?>
    <a href="?page=<?= $page + 1 ?>">Next</a>
<?php endif; ?>

</body>
</html>

<?php
ini_set("display_errors", "1");
error_reporting(E_ALL);

session_start();

$students = $_SESSION["students"] ?? [];

$pageTitle = "Class List";
require __DIR__ . "/header.php";
?>

<h2>Class List</h2>

<?php if (isset($_GET["saved"]) && $_GET["saved"] === "1"): ?>
    <p style="color: green;">Student saved successfully!</p>
<?php endif; ?>

<p><a href="add-student.php">Add Another Student</a></p>

<?php if (!$students): ?>
    <p>No students have been added yet.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Name</th>
                <th>Score</th>
                <th>Section</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student["name"]) ?></td>
                    <td><?= htmlspecialchars((string) $student["score"]) ?></td>
                    <td><?= htmlspecialchars($student["section"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require __DIR__ . "/footer.php"; ?>

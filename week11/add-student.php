<?php

error_reporting(E_ALL);

session_start();

$errors = [];

$name = "";
$score = "";
$section = "";

if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($_POST) && empty($_FILES)
    && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    $errors["post"] = "That upload was too large. The limit is " . ini_get("post_max_size") . ".";
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $score = trim($_POST["score"] ?? "");
    $section = trim($_POST["section"] ?? "");

    if ($name === "") {
        $errors["name"] = "Name is required.";
    } elseif (mb_strlen($name) > 60) {
        $errors["name"] = "Name must not exceed 60 characters.";
    }

    if ($score === "" || !is_numeric($score)) {
        $errors["score"] = "Score must be a number.";
    } elseif ($score < 0 || $score > 100) {
        $errors["score"] = "Score must be between 0 and 100.";
    }

    if (!in_array($section, ["3-A", "3-B"], true)) {
        $errors["section"] = "Choose a valid section.";
    }

    if (!$errors) {
        $_SESSION["students"][] = [
            "name" => $name,
            "score" => $score,
            "section" => $section
        ];

        header("Location: ../week8/class-list.php?saved=1");
        exit;
    }
}

$pageTitle = "Add Student";
require __DIR__ . "/../week8/header.php";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 600px;
        margin: 40px auto;
        padding: 20px;
    }

    label {
        display: block;
        margin-top: 15px;
    }

    input, select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        box-sizing: border-box;
    }

    button {
        margin-top: 20px;
        padding: 10px 20px;
    }

    .err {
        color: #900;
        margin-top: 5px;
    }
</style>

<h2>Add Student</h2>

<?php if (isset($errors["post"])): ?>
    <p class="err"><?= htmlspecialchars($errors["post"]) ?></p>
<?php endif; ?>

<form method="post">
    <label for="name">Student Name</label>
    <input
        type="text"
        id="name"
        name="name"
        maxlength="60"
        value="<?= htmlspecialchars($name) ?>"
        required
    >

    <?php if (isset($errors["name"])): ?>
        <p class="err"><?= htmlspecialchars($errors["name"]) ?></p>
    <?php endif; ?>

    <label for="score">Score</label>
    <input
        type="number"
        id="score"
        name="score"
        min="0"
        max="100"
        value="<?= htmlspecialchars($score) ?>"
        required
    >

    <?php if (isset($errors["score"])): ?>
        <p class="err"><?= htmlspecialchars($errors["score"]) ?></p>
    <?php endif; ?>

    <label for="section">Section</label>
    <select id="section" name="section" required>
        <option value="">Choose section</option>
        <option value="3-A" <?= $section === "3-A" ? "selected" : "" ?>>3-A</option>
        <option value="3-B" <?= $section === "3-B" ? "selected" : "" ?>>3-B</option>
    </select>

    <?php if (isset($errors["section"])): ?>
        <p class="err"><?= htmlspecialchars($errors["section"]) ?></p>
    <?php endif; ?>

    <?php if (in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"], true)): ?>
        <input type="hidden" name="payload" id="payload">
        <button
            type="button"
            onclick="
                document.getElementById('payload').value = 'A'.repeat(9 * 1024 * 1024);
                document.getElementById('payloadStatus').textContent = '9 MiB test data ready.';
            "
        >Generate 9 MiB Test Data</button>
        <p id="payloadStatus"></p>
    <?php endif; ?>

    <button type="submit">Submit Student</button>
</form>

<?php require __DIR__ . "/../week8/footer.php"; ?>

<?php
require __DIR__ . "/session.php";
require __DIR__ . "/seo.php";
require __DIR__ . "/validation.php";

$name = "";
$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim(is_string($_POST["name"] ?? null) ? $_POST["name"] : "");
    $email = strtolower(trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : ""));
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    if (!validToken()) {
        http_response_code(400);
        $error = "Please reload the form and try again.";
    } elseif (!validRegistration($name, $email, $password)) {
        $error = "Enter a name, valid email and a nonblank password of 12 to 72 bytes.";
    } else {
        require __DIR__ . "/../db.php";
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO $usersTable (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? null) !== 1062) {
                error_log("Week 16 registration failed.");
                $error = "Unable to process registration.";
            }
        }

        // Use the same response for new and existing emails.
        if ($error === "") {
            header("Location: " . appUrl("lesson1/login.php?registered=1"), true, 303);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account | Week 16 Private Notes</title>
    <meta name="description" content="Create an account to keep your notes in one place. Add, read and manage your own notes in this student web application.">
    <link rel="canonical" href="<?= e(publicPageUrl("lesson1/register.php")) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Create an Account | Week 16 Private Notes">
    <meta property="og:description" content="Create an account to keep your notes in one place. Add, read and manage your own notes in this student web application.">
    <meta property="og:url" content="<?= e(publicPageUrl("lesson1/register.php")) ?>">
    <meta property="og:image" content="<?= e(publicPageUrl("lesson1/assets/notes-preview.png")) ?>">
    <meta property="og:image:alt" content="Private Notes - a student web application">
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
</head>
<body>
    <h1>Register</h1>
    <?php if ($error !== ""): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <p><label>Name <input name="name" maxlength="120" value="<?= e($name) ?>" required></label></p>
        <p><label>Email <input type="email" name="email" maxlength="120" value="<?= e($email) ?>" required></label></p>
        <p><label>Password <input type="password" name="password" minlength="12" maxlength="72" autocomplete="new-password" required></label></p>
        <button type="submit">Register</button>
    </form>
    <p><a href="<?= e(appUrl("lesson1/login.php")) ?>">Login</a></p>
</body>
</html>

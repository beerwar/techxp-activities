<?php
require __DIR__ . "/session.php";
require __DIR__ . "/seo.php";
require __DIR__ . "/attempts.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : ""));
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $ip = $_SERVER["REMOTE_ADDR"] ?? "unknown";

    if (!validToken()) {
        http_response_code(400);
        $error = "Please reload the form and try again.";
    } else {
        require __DIR__ . "/../db.php";
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash FROM $usersTable WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Run password_verify even when no account exists.
        $dummy = '$2y$10$fFhfR6T81bygF8CgFujksOrr.5NITf9SxnwTWEAYPZBs9Cw89sMa2';
        $account = $user ? strtolower($user["email"]) : $email;
        $delayed = recentFailures($pdo, $attemptsTable, "account", $account) >= 3
            || recentFailures($pdo, $attemptsTable, "ip", $ip) >= 3;

        if ($delayed) {
            sleep(1);
        }

        $valid = password_verify($password, $user ? $user["password_hash"] : $dummy);

        if ($user && $valid && strlen($password) <= 72 && !str_contains($password, "\0")) {
            if (!session_regenerate_id(true)) {
                http_response_code(500);
                exit("Unable to start a new session.");
            }
            $_SESSION = [];
            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["user_name"] = $user["name"];
            clearAccountFailures($pdo, $attemptsTable, $account);
            header("Location: " . appUrl("lesson1/dashboard.php"), true, 303);
            exit;
        }

        $accountFailures = countFailure($pdo, $attemptsTable, "account", $account);
        $ipFailures = countFailure($pdo, $attemptsTable, "ip", $ip);
        if (!$delayed && ($accountFailures >= 3 || $ipFailures >= 3)) {
            sleep(1);
        }

        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In to Your Account | Week 16 Private Notes</title>
    <meta name="description" content="Log in to your private notes account to view your dashboard, write notes and manage the notes you have saved.">
    <link rel="canonical" href="<?= e(publicPageUrl("lesson1/login.php")) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Log In to Your Account | Week 16 Private Notes">
    <meta property="og:description" content="Log in to your private notes account to view your dashboard, write notes and manage the notes you have saved.">
    <meta property="og:url" content="<?= e(publicPageUrl("lesson1/login.php")) ?>">
    <meta property="og:image" content="<?= e(publicPageUrl("lesson1/assets/notes-preview.png")) ?>">
    <meta property="og:image:alt" content="Private Notes - a student web application">
    <link rel="icon" type="image/svg+xml" href="<?= e(appUrl("lesson1/assets/favicon.svg")) ?>">
</head>
<body>
    <h1>Login</h1>
    <?php if (isset($_GET["registered"])): ?>
        <p>Registration request processed. You may log in.</p>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <p><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e(appUrl("lesson1/login.php")) ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <p><label>Email <input type="email" name="email" maxlength="120" autocomplete="username" required></label></p>
        <p><label>Password <input type="password" name="password" autocomplete="current-password" required></label></p>
        <button type="submit">Login</button>
    </form>
    <p><a href="<?= e(appUrl("lesson1/register.php")) ?>">Register</a></p>
</body>
</html>

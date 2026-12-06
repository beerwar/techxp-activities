<?php
require __DIR__ . "/db.php";

$name = "";
$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim(is_string($_POST["name"] ?? null) ? $_POST["name"] : "");
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    if ($name === "" || strlen($name) > 60 || strlen($email) > 254
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8 || strlen($password) > 72) {
        $error = "Enter a valid name, email and password (8-72 bytes).";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO $users (name, email, password_hash) VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $email, $hash]);

            header("Location: login.php?created=1", true, 303);
            exit;
        } catch (PDOException $e) {
            $error = "Unable to create account.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
</head>
<body>
    <h1>Sign Up</h1>

    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form method="post">
        <p>
            <label>Name
                <input name="name" maxlength="60" required
                    value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>">
            </label>
        </p>

        <p>
            <label>Email
                <input type="email" name="email" maxlength="254" required
                    value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
            </label>
        </p>

        <p>
            <label>Password
                <input type="password" name="password" minlength="8" maxlength="72" required>
            </label>
        </p>

        <button type="submit">Sign Up</button>
    </form>

    <p><a href="login.php">Log in</a></p>
</body>
</html>

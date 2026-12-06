<?php
session_name("WST1516SESSID");
session_set_cookie_params([
    "httponly" => true,
    "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
    "samesite" => "Lax",
    "path" => "/week15-16/"
]);
ini_set("session.use_strict_mode", "1");
session_start();
header("Cache-Control: no-store");

require __DIR__ . "/db.php";

$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";

    $stmt = $pdo->prepare(
        "SELECT id, name, password_hash FROM $users WHERE email = ?"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password_hash"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];

        header("Location: login.php", true, 303);
        exit;
    }

    $error = "Invalid email or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>

    <?php if (isset($_SESSION["user_id"])): ?>
        <p>Welcome, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8") ?>.</p>
    <?php else: ?>
        <?php if (isset($_GET["created"])): ?>
            <p>Account created. You may log in.</p>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php endif; ?>

        <form method="post">
            <p>
                <label>Email
                    <input type="email" name="email" required
                        value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
                </label>
            </p>

            <p>
                <label>Password
                    <input type="password" name="password" required>
                </label>
            </p>

            <button type="submit">Log in</button>
        </form>

        <p><a href="signup.php">Create an account</a></p>
    <?php endif; ?>
</body>
</html>

<?php
ini_set("display_errors", "0");
error_reporting(E_ALL);

session_start();
require __DIR__ . "/db.php";

function findUserByEmail(PDO $pdo, string $tablePrefix, string $email): ?array {
    $stmt = $pdo->prepare(
        "SELECT id, name, email, password_hash FROM {$tablePrefix}users WHERE email = ?"
    );
    $stmt->execute([$email]);
    return $stmt->fetch() ?: null;
}

$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Invalid email or password.";
    } else {
        $foundUser = findUserByEmail($pdo, $tablePrefix, $email);

        if ($foundUser !== null && password_verify($password, $foundUser["password_hash"])) {
            session_regenerate_id(true);

            $_SESSION["user_id"] = $foundUser["id"];
            $_SESSION["user_name"] = $foundUser["name"];

            header("Location: students.php");
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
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

    <?php if ($error !== ""): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= htmlspecialchars($email) ?>"
        >

        <label for="password">Password:</label>
        <input
            type="password"
            id="password"
            name="password"
        >

        <button type="submit">Login</button>
    </form>
</body>
</html>
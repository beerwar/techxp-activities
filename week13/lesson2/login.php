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
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>
    <main class="container py-4">
        <div class="form-panel card mx-auto">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Login</h1>

                <?php if ($error !== ""): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="post" action="login.php">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($email) ?>"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>

                    <button class="btn btn-primary" type="submit">Login</button>
                </form>
            </div>
        </div>
    </main>

    <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
</body>
</html>

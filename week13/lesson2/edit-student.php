<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/db.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT id, full_name, email, year_level FROM {$tablePrefix}students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
  http_response_code(404);
  exit("No such student.");
}

$errors = [];
$name   = $student["full_name"];
$email  = $student["email"];
$year   = (int)$student["year_level"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name  = trim($_POST["full_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $year  = (int)($_POST["year_level"] ?? 0);

  if ($name === "") {
    $errors[] = "Name is required.";
  } elseif (mb_strlen($name) > 120) {
    $errors[] = "Name must be 120 characters or fewer.";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email.";
  } elseif (mb_strlen($email) > 120) {
    $errors[] = "Email must be 120 characters or fewer.";
  }
  if ($year < 1 || $year > 6) {
    $errors[] = "Year level must be between 1 and 6.";
  }

  if (!$errors) {
    try {
      $stmt = $pdo->prepare(
        "UPDATE {$tablePrefix}students SET full_name = ?, email = ?, year_level = ? WHERE id = ?"
      );
      $stmt->execute([$name, $email, $year, $id]);

      header("Location: student.php?id=" . $id);       // Post/Redirect/Get
      exit;

    } catch (PDOException $e) {
      if (($e->errorInfo[1] ?? 0) == 1062) {
        $errors[] = "That email is already registered.";
      } else {
        error_log($e->getMessage());
        $errors[] = "Could not save. Please try again.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit student</title>
    <link rel="stylesheet" href="vendor/bootstrap-5.3.3.min.css">
    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>
    <main class="container py-4">
        <div class="form-panel card mx-auto">
            <div class="card-body p-4">
                <h1 class="h3 mb-4">Edit student</h1>

                <?php foreach ($errors as $err): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($err) ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Name</label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            class="form-control"
                            value="<?= htmlspecialchars($name) ?>"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="text"
                            id="email"
                            name="email"
                            class="form-control"
                            value="<?= htmlspecialchars($email) ?>"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="year_level" class="form-label">Year level</label>
                        <input
                            type="number"
                            id="year_level"
                            name="year_level"
                            class="form-control"
                            min="1"
                            max="6"
                            value="<?= (int)$year ?>"
                        >
                    </div>

                    <button class="btn btn-primary">Save changes</button>
                    <a class="btn btn-outline-secondary" href="student.php?id=<?= (int)$id ?>">Cancel</a>
                </form>
            </div>
        </div>
    </main>

    <script src="vendor/bootstrap-5.3.3.bundle.min.js"></script>
</body>
</html>

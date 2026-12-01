<?php
$username = trim($_POST["username"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Greeting</title>
</head>
<body>
  <?php if ($username === ""): ?>
    <p>Please enter your name so I can greet you.</p>
    <p><a href="contact.html">Go back to the form</a></p>
  <?php else: ?>
    <h1>Hello, <?= htmlspecialchars($username) ?>!</h1>
  <?php endif; ?>
</body>
</html>
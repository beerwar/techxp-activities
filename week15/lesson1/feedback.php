<?php
require __DIR__ . "/../includes/csp.php";
require __DIR__ . "/../../week10/db.php";

$categories = ["General", "Suggestion", "Concern"];
$errors = [];
$name = "";
$email = "";
$body = "";
$category = "";
$attachment = null;
$uploadDir = dirname($_SERVER["DOCUMENT_ROOT"]) . "/private-uploads/week15";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim(is_string($_POST["name"] ?? null) ? $_POST["name"] : "");
    $email = trim(is_string($_POST["email"] ?? null) ? $_POST["email"] : "");
    $body = trim(is_string($_POST["body"] ?? null) ? $_POST["body"] : "");
    $category = is_string($_POST["category"] ?? null) ? $_POST["category"] : "";

    if ($name === "" || mb_strlen($name) > 60) {
        $errors[] = "Enter a name of up to 60 characters.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $errors[] = "Enter a valid email address.";
    }

    if ($body === "" || mb_strlen($body) > 1000) {
        $errors[] = "Enter a message of up to 1000 characters.";
    }

    if (!in_array($category, $categories, true)) {
        $errors[] = "Choose a valid category.";
    }

    $file = $_FILES["attachment"] ?? null;
    $uploadError = $file["error"] ?? null;
    $extension = null;

    if ($file !== null && $uploadError !== UPLOAD_ERR_NO_FILE) {
        if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
            $errors[] = "The image must be 2 MB or smaller.";
        } elseif ($uploadError !== UPLOAD_ERR_OK
            || !is_string($file["tmp_name"] ?? null)
            || !is_uploaded_file($file["tmp_name"])
            || ($size = filesize($file["tmp_name"])) === false) {
            $errors[] = "Upload failed. Choose an image up to 2 MB.";
        } elseif ($size > 2 * 1024 * 1024) {
            $errors[] = "The image must be 2 MB or smaller.";
        } elseif (!function_exists("finfo_open")) {
            $errors[] = "Image uploads are unavailable right now.";
        } else {
            $types = ["image/jpeg" => "jpg", "image/png" => "png"];
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $fileInfo !== false ? finfo_file($fileInfo, $file["tmp_name"]) : false;
            $extension = $types[$mime] ?? null;

            if ($extension === null) {
                $errors[] = "Only JPEG and PNG images are allowed.";
            }
        }
    }

    if (empty($errors) && $extension !== null) {
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0700, true);
        }

        // Generate the stored filename on the server.
        $attachment = bin2hex(random_bytes(16)) . "." . $extension;

        if (!@move_uploaded_file($file["tmp_name"], $uploadDir . "/" . $attachment)) {
            $attachment = null;
            $errors[] = "Unable to save the uploaded image.";
        }
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO week15_feedback (name, email, body, category, attachment) VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([$name, $email, $body, $category, $attachment]);

            header("Location: feedback.php?saved=1", true, 303);
            exit;
        } catch (PDOException $e) {
            if ($attachment !== null) {
                unlink($uploadDir . "/" . $attachment);
            }

            error_log("Week 15 feedback could not be saved.");
            $errors[] = "Unable to save feedback. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 15 - Feedback</title>
</head>
<body>
    <h1>Feedback Form</h1>

    <?php if (isset($_GET["saved"])): ?>
        <p>Feedback saved.</p>
    <?php endif; ?>

    <?php if ($errors): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <p>
            <label>Name
                <input name="name" maxlength="60" required
                    value="<?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?>">
            </label>
        </p>

        <p>
            <label>Email
                <input name="email" type="email" maxlength="254" required
                    value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>">
            </label>
        </p>

        <p>
            <label>Category
                <select name="category" required>
                    <option value="">Choose a category</option>
                    <?php foreach ($categories as $option): ?>
                        <option value="<?= htmlspecialchars($option, ENT_QUOTES, "UTF-8") ?>"
                            <?= $category === $option ? "selected" : "" ?>>
                            <?= htmlspecialchars($option, ENT_QUOTES, "UTF-8") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>

        <p>
            <label>Message
                <textarea name="body" maxlength="1000" required><?= htmlspecialchars($body, ENT_QUOTES, "UTF-8") ?></textarea>
            </label>
        </p>

        <p>
            <label>Attachment (optional, JPEG or PNG, up to 2 MB)
                <input type="file" name="attachment" accept="image/jpeg,image/png">
            </label>
        </p>

        <button type="submit">Submit</button>
    </form>
</body>
</html>

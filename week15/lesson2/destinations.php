<?php
$value = is_string($_GET["value"] ?? null) ? $_GET["value"] : "";

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

$url = null;
$scheme = parse_url($value, PHP_URL_SCHEME);

if (is_string($scheme)
    && in_array(strtolower($scheme), ["http", "https"], true)
    && filter_var($value, FILTER_VALIDATE_URL) !== false) {
    $url = $value;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Week 15 - Four Destinations</title>
</head>
<body>
    <h1>Four Destinations</h1>

    <form method="get">
        <label>Value
            <input name="value" size="40" value="<?= e($value) ?>">
        </label>
        <button type="submit">Submit</button>
    </form>

    <h2>Paragraph</h2>
    <p id="paragraph"><?= e($value) ?></p>

    <h2>Quoted Attribute</h2>
    <input id="quoted" size="40" value="<?= e($value) ?>" aria-label="Quoted attribute result" readonly>

    <h2>Link (href)</h2>
    <?php if ($url !== null): ?>
        <p><a id="link" href="<?= e($url) ?>">Open URL</a></p>
    <?php else: ?>
        <p id="link">Enter a valid HTTP or HTTPS URL to create a link.</p>
    <?php endif; ?>

    <h2>JavaScript String</h2>
    <p id="script-value"></p>

    <script>
        const value = <?= json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) ?>;
        document.getElementById("script-value").textContent = value;
    </script>
</body>
</html>

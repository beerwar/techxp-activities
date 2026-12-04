<?php
require __DIR__ . '/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(405, ['error' => 'Method not allowed.']);
}

$since = filter_var($_GET['since'] ?? '0', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0]
]);
if ($since === false) {
    respond(400, ['error' => 'since must be a non-negative integer.']);
}

try {
    $stmt = $pdo->prepare(
        'SELECT id, message, created_at FROM messages
         WHERE id > ? ORDER BY id ASC LIMIT 100'
    );
    $stmt->bindValue(1, $since, PDO::PARAM_INT);
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $latest = $since;
    if ($messages) {
        $latest = (int) $messages[count($messages) - 1]['id'];
    }

    respond(200, ['data' => $messages, 'latest' => $latest]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Could not load messages.']);
}

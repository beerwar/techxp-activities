<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
ini_set('display_errors', '0');

function respond(int $status, array $data): void {
    http_response_code($status);
    if ($status >= 400 && isset($data['error'])) {
        $codes = [
            400 => 'validation_failed',
            401 => 'unauthorized',
            403 => 'forbidden',
            404 => 'not_found',
            405 => 'method_not_allowed',
            409 => 'conflict',
            415 => 'unsupported_media_type',
            500 => 'server_error'
        ];
        $data['code'] = $codes[$status] ?? 'request_failed';
    }
    echo json_encode($data);
    exit;
}

function rejectKey(): void {
    header('WWW-Authenticate: Bearer realm="students-api"');
    respond(401, ['error' => 'Invalid API key']);
}

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    respond(403, ['error' => 'Local access only.']);
}

$header = $_SERVER['HTTP_AUTHORIZATION']
    ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
    ?? '';
if ($header === '' && function_exists('getallheaders')) {
    foreach (getallheaders() as $name => $value) {
        if (strcasecmp($name, 'Authorization') === 0) {
            $header = $value;
            break;
        }
    }
}

if (!preg_match('/^Bearer\s+([0-9a-f]{32})$/i', $header, $match)) {
    rejectKey();
}

try {
    require_once __DIR__ . '/../db.php';
    $stmt = $pdo->prepare(
        'SELECT id, user_id FROM api_keys WHERE api_key = ? AND revoked_at IS NULL'
    );
    $stmt->execute([strtolower($match[1])]);
    $keyRow = $stmt->fetch();

    if (!$keyRow) {
        rejectKey();
    }
    $current_user_id = (int) $keyRow['user_id'];
    $key_id = (int) $keyRow['id'];
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Could not verify API key.']);
}

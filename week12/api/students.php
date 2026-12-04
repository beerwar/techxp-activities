<?php
require __DIR__ . '/guard.php';

$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    respond(405, ['error' => 'Method not allowed.']);
}

if ($method === 'POST') {
    $type = strtolower(
        trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])
    );
    if ($type !== 'application/json') {
        respond(415, ['error' => 'Send application/json.']);
    }
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '' && !in_array($origin, ['http://localhost', 'http://127.0.0.1'], true)) {
        respond(403, ['error' => 'Origin not allowed.']);
    }

    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body) || json_last_error() !== JSON_ERROR_NONE) {
        respond(400, ['error' => 'Invalid JSON body.']);
    }

    $name = is_string($body['name'] ?? null) ? trim($body['name']) : '';
    $email = is_string($body['email'] ?? null) ? trim($body['email']) : '';
    $year = filter_var($body['year_level'] ?? 1, FILTER_VALIDATE_INT);

    if ($name === '' || mb_strlen($name) > 120) {
        respond(400, ['error' => 'Name is required and must be at most 120 characters.']);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        respond(400, ['error' => 'Enter a valid email address.']);
    }
    if ($year === false || $year < 1 || $year > 4) {
        respond(400, ['error' => 'Year level must be 1 to 4.']);
    }
}

try {
    if ($method === 'GET') {
        $per = min(100, max(1, (int) ($_GET['per_page'] ?? 20)));
        $page = min(
            intdiv(PHP_INT_MAX, $per),
            max(1, (int) ($_GET['page'] ?? 1))
        );
        $off = ($page - 1) * $per;
        $total = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
        $stmt = $pdo->prepare(
            'SELECT id, full_name, email FROM students ORDER BY id LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $per, PDO::PARAM_INT);
        $stmt->bindValue(2, $off, PDO::PARAM_INT);
        $stmt->execute();
        respond(200, [
            'data' => $stmt->fetchAll(),
            'page' => $page,
            'per_page' => $per,
            'total' => $total,
            'total_pages' => (int) ceil($total / $per)
        ]);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO students (full_name, email, year_level) VALUES (?, ?, ?)'
    );
    $stmt->execute([$name, $email, $year]);

    respond(201, [
        'id' => (int) $pdo->lastInsertId(),
        'full_name' => $name,
        'email' => $email
    ]);
} catch (PDOException $e) {
    if ($method === 'POST' && $e->getCode() === '23000'
        && (int) ($e->errorInfo[1] ?? 0) === 1062) {
        respond(409, ['error' => 'Email already exists.']);
    }
    error_log($e->getMessage());
    respond(500, ['error' => 'Database request failed.']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Could not complete the request.']);
}

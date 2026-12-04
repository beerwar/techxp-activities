<?php
require __DIR__ . '/guard.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    respond(405, ['error' => 'Method not allowed.']);
}

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = $pdo->prepare(
        'SELECT id, full_name, email FROM students WHERE id = ?'
    );
    $stmt->execute([$id]);
    $student = $stmt->fetch();

    if (!$student) {
        respond(404, ['error' => 'Student not found']);
    }

    respond(200, $student);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Could not load student.']);
}

<?php
function countFailure(PDO $pdo, string $attemptsTable, string $scope, string $value): int
{
    $key = hash("sha256", $value);
    $stmt = $pdo->prepare(
        "INSERT INTO $attemptsTable (scope, attempt_key, failures, window_started)
         VALUES (?, ?, 1, NOW())
         ON DUPLICATE KEY UPDATE
         failures = IF(window_started < NOW() - INTERVAL 15 MINUTE, 1, LEAST(failures + 1, 1000000)),
         window_started = IF(window_started < NOW() - INTERVAL 15 MINUTE, NOW(), window_started)"
    );
    $stmt->execute([$scope, $key]);
    $stmt = $pdo->prepare("SELECT failures FROM $attemptsTable WHERE scope = ? AND attempt_key = ?");
    $stmt->execute([$scope, $key]);
    return (int)$stmt->fetchColumn();
}

function recentFailures(PDO $pdo, string $attemptsTable, string $scope, string $value): int
{
    $stmt = $pdo->prepare(
        "SELECT failures FROM $attemptsTable WHERE scope = ? AND attempt_key = ?
         AND window_started >= NOW() - INTERVAL 15 MINUTE"
    );
    $stmt->execute([$scope, hash("sha256", $value)]);
    return (int)$stmt->fetchColumn();
}

function clearAccountFailures(PDO $pdo, string $attemptsTable, string $email): void
{
    $stmt = $pdo->prepare("DELETE FROM $attemptsTable WHERE scope = 'account' AND attempt_key = ?");
    $stmt->execute([hash("sha256", $email)]);
}

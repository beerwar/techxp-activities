<?php

declare(strict_types=1);

function listStudents(
    PDO $pdo,
    bool $authorized,
    int $page = 1,
    int $pageSize = 10
): array {
    // Authorization must come from a trusted server-side check.
    if (!$authorized) {
        throw new RuntimeException("Access denied.");
    }

    // Ensure database failures throw exceptions.
    if ($pdo->getAttribute(PDO::ATTR_ERRMODE) !== PDO::ERRMODE_EXCEPTION) {
        throw new RuntimeException("PDO exception mode is required.");
    }

    // Clamp page size between 1 and 50.
    $pageSize = max(1, min(50, $pageSize));

    // Count the total number of students.
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM students");
    $countStmt->execute();

    $count = $countStmt->fetchColumn();

    if ($count === false) {
        throw new RuntimeException("Unable to count students.");
    }

    $totalStudents = (int) $count;

    // Calculate total pages and clamp the requested page.
    $totalPages = max(1, (int) ceil($totalStudents / $pageSize));
    $page = max(1, min($page, $totalPages));

    $offset = ($page - 1) * $pageSize;

    // Retrieve only the required columns.
    $stmt = $pdo->prepare(
        "SELECT id, full_name, year_level
         FROM students
         ORDER BY id ASC
         LIMIT :limit OFFSET :offset"
    );

    $stmt->bindValue(":limit", $pageSize, PDO::PARAM_INT);
    $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Return data and pagination metadata.
    return [
        "students" => $stmt->fetchAll(PDO::FETCH_ASSOC),
        "pagination" => [
            "page" => $page,
            "page_size" => $pageSize,
            "total_students" => $totalStudents,
            "total_pages" => $totalPages,
            "has_previous" => $page > 1,
            "has_next" => $page < $totalPages
        ]
    ];
}
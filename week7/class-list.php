<?php
ini_set("display_errors", "1");
error_reporting(E_ALL);

$students = [
    ["name" => "Beerwar", "score" => 92],
    ["name" => "Beluga", "score" => 85],
    ["name" => "Arnold", "score" => 74],
    ["name" => "Agaw", "score" => 0],
    ["name" => "Week7 ni Velarde", "score" => 68]
];

$class = "BSIT-3B";

function showClass(string $class): void
{
    echo "<p>Class: " . htmlspecialchars($class) . "</p>";
}

function transmute(int $score): string
{
    if ($score >= 90) {
        return "Excellent";
    } elseif ($score >= 75) {
        return "Passed";
    } else {
        return "Failed";
    }
}

function countPassing(array $rows): int
{
    $count = 0;

    foreach ($rows as $student) {
        if ($student["score"] >= 75) {
            $count++;
        }
    }

    return $count;
}

$totalScore = array_sum(array_column($students, "score"));
$average = $totalScore / count($students);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class List</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        .failing {
            background-color: #ffe0e0;
            color: #900;
        }
    </style>
</head>
<body>
    <h1>Class List</h1>

    <?php showClass($class); ?>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Score</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr class="<?= $student["score"] < 75 ? "failing" : "" ?>">
                    <td><?= htmlspecialchars($student["name"]) ?></td>
                    <td><?= $student["score"] ?></td>
                    <td><?= transmute($student["score"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p>Students passing: <?= countPassing($students) ?></p>
    <p>Class average: <?= number_format($average, 2) ?></p>
</body>
</html>

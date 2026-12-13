<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Course: INS3064 — Multimedia Design and Web Development
 * Assignment: Week 02 — Homework 02: Student Grade Calculator
 */

// Student dataset (at least 5 students, including edge cases: all 100s, all 0s, identical scores, boundary 90)
$students = [
    ['name' => 'Hoang Thu Hang',   'scores' => [92, 88, 95, 85]],  // Exact 90.0 boundary -> A
    ['name' => 'Nguyen Minh Tuan', 'scores' => [100, 100, 100, 100]], // Edge case: perfect 100s -> A
    ['name' => 'Tran Bao Ngoc',    'scores' => [82, 85, 80, 84]],  // B range
    ['name' => 'Le Quoc Anh',      'scores' => [75, 75, 75, 75]],  // Edge case: identical scores -> C
    ['name' => 'Pham Gia Huy',     'scores' => [62, 68, 64, 66]],  // D range
    ['name' => 'Do Thanh Dat',     'scores' => [0, 0, 0, 0]],      // Edge case: all 0s -> F
];

/**
 * Compute the arithmetic mean of an array of numeric scores using a for loop,
 * rounded to 1 decimal place.
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $total = 0.0;
    for ($i = 0; $i < $count; $i++) {
        $total += $scores[$i];
    }

    return round($total / $count, 1);
}

/**
 * Assign a letter grade based on the numeric average.
 */
function assignGrade(float $average): string
{
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

// Compute statistics for every student
$results = [];
foreach ($students as $student) {
    $scores = $student['scores'];
    $average = calculateAverage($scores);
    $grade = assignGrade($average);

    $results[] = [
        'name'    => $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => max($scores),
        'lowest'  => min($scores),
        'grade'   => $grade,
    ];
}

// Sort results by average descending (highest average first)
usort($results, function (array $a, array $b): int {
    return $b['average'] <=> $a['average'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 36px 16px;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin-top: 0;
            color: #1e3a8a;
        }
        p.subtitle {
            color: #64748b;
            margin-bottom: 22px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 12px 10px;
            text-align: center;
        }
        th {
            background: #1e3a8a;
            color: #ffffff;
            font-weight: 600;
        }
        td.name-col, td.scores-col {
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .grade-badge {
            display: inline-block;
            min-width: 34px;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: bold;
        }
        .grade-a { background: #dcfce7; color: #166534; }
        .grade-b { background: #dbeafe; color: #1e40af; }
        .grade-c { background: #fef9c3; color: #854d0e; }
        .grade-d { background: #ffedd5; color: #9a3412; }
        .grade-f { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Grade Calculator</h1>
        <p class="subtitle">Ranked by average score (descending) &mdash; includes edge cases (all 100s, identical scores, boundary 90.0, all 0s).</p>

        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Name</th>
                    <th>Scores</th>
                    <th>Average</th>
                    <th>Highest</th>
                    <th>Lowest</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php $rank = 1; ?>
                <?php foreach ($results as $row): ?>
                    <?php
                    $gradeClass = match ($row['grade']) {
                        'A' => 'grade-a',
                        'B' => 'grade-b',
                        'C' => 'grade-c',
                        'D' => 'grade-d',
                        default => 'grade-f',
                    };
                    ?>
                    <tr>
                        <td><?= $rank++ ?></td>
                        <td class="name-col"><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="scores-col"><?= htmlspecialchars(implode(', ', $row['scores']), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><strong><?= number_format($row['average'], 1) ?></strong></td>
                        <td><?= htmlspecialchars((string) $row['highest'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['lowest'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <span class="grade-badge <?= $gradeClass ?>">
                                <?= htmlspecialchars($row['grade'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

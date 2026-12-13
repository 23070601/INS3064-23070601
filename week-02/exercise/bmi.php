<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 02 — Exercise A: BMI Calculator
 */

// Primary sample variables: height in meters, weight in kilograms
$height = 1.62;
$weight = 52.0;

/**
 * Calculate Body Mass Index and return both rounded value and classification.
 */
function evaluateBmi(float $heightMeters, float $weightKg): array
{
    $bmi = round($weightKg / ($heightMeters * $heightMeters), 2);

    if ($bmi < 18.5) {
        $category = 'Underweight';
        $badgeClass = 'underweight';
    } elseif ($bmi < 25.0) {
        $category = 'Normal weight';
        $badgeClass = 'normal';
    } elseif ($bmi < 30.0) {
        $category = 'Overweight';
        $badgeClass = 'overweight';
    } else {
        $category = 'Obese';
        $badgeClass = 'obese';
    }

    return ['bmi' => $bmi, 'category' => $category, 'class' => $badgeClass];
}

// Primary evaluation
$primary = evaluateBmi($height, $weight);

// Bonus: multiple test combinations covering all BMI categories
$testCases = [
    ['label' => 'Case 1 (Underweight)', 'height' => 1.70, 'weight' => 50.0],
    ['label' => 'Case 2 (Normal)',      'height' => 1.65, 'weight' => 58.0],
    ['label' => 'Case 3 (Overweight)',  'height' => 1.72, 'weight' => 80.0],
    ['label' => 'Case 4 (Obese)',       'height' => 1.68, 'weight' => 92.0],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 32px 16px; color: #1f2937; }
        .container { max-width: 720px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1, h2 { color: #1e40af; }
        .result-card { background: #eff6ff; border-left: 4px solid #2563eb; padding: 16px 20px; border-radius: 8px; margin-bottom: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px 12px; text-align: left; }
        th { background: #1e40af; color: #fff; }
        tr:nth-child(even) { background: #f9fafb; }
        .badge { padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: bold; display: inline-block; }
        .underweight { background: #dbeafe; color: #1d4ed8; }
        .normal      { background: #dcfce7; color: #15803d; }
        .overweight  { background: #fef3c7; color: #b45309; }
        .obese       { background: #fee2e2; color: #b91c1c; }
    </style>
</head>
<body>
    <div class="container">
        <h1>BMI Calculator</h1>

        <div class="result-card">
            <p><strong>Height:</strong> <?= number_format($height, 2) ?> m</p>
            <p><strong>Weight:</strong> <?= number_format($weight, 1) ?> kg</p>
            <p><strong>Calculated BMI:</strong> <?= number_format($primary['bmi'], 2) ?></p>
            <p><strong>Category:</strong>
                <span class="badge <?= htmlspecialchars($primary['class'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($primary['category'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </p>
        </div>

        <h2>Bonus: Test Cases Table</h2>
        <table>
            <thead>
                <tr>
                    <th>Test Case</th>
                    <th>Height (m)</th>
                    <th>Weight (kg)</th>
                    <th>BMI</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testCases as $case): ?>
                    <?php $eval = evaluateBmi($case['height'], $case['weight']); ?>
                    <tr>
                        <td><?= htmlspecialchars($case['label'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($case['height'], 2) ?></td>
                        <td><?= number_format($case['weight'], 1) ?></td>
                        <td><?= number_format($eval['bmi'], 2) ?></td>
                        <td>
                            <span class="badge <?= htmlspecialchars($eval['class'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($eval['category'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

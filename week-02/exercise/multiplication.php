<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 02 — Exercise B: Multiplication Table (2 to 9)
 */

$max = 9;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2 - 9)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 32px 16px; color: #1f2937; }
        .container { max-width: 980px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #0f172a; margin-top: 0; }
        .legend { font-size: 14px; margin-bottom: 14px; color: #475569; }
        .legend span { display: inline-block; padding: 2px 8px; border-radius: 4px; margin-right: 10px; }
        .legend .sq { background: #fef08a; border: 1px solid #eab308; }
        .legend .ten { background: #dbeafe; border: 1px solid #3b82f6; }
        table { width: 100%; border-collapse: collapse; text-align: center; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 6px; font-size: 14px; }
        th { background: #1e293b; color: #ffffff; }
        tbody tr:nth-child(odd) { background: #ffffff; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        td.mult-ten { background: #dbeafe; font-weight: bold; color: #1e40af; }
        td.perfect-square { background: #fef08a; font-weight: bold; color: #854d0e; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Multiplication Table (2 to <?= $max ?>)</h1>
        <p class="legend">
            Highlight legend:
            <span class="sq">Perfect square (e.g., 4, 9, 16, 25...)</span>
            <span class="ten">Multiple of 10</span>
        </p>

        <table>
            <thead>
                <tr>
                    <?php for ($col = 2; $col <= $max; $col++): ?>
                        <th>&times; <?= $col ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($row = 1; $row <= 10; $row++): ?>
                    <tr>
                        <?php for ($col = 2; $col <= $max; $col++): ?>
                            <?php
                            $product = $col * $row;
                            $sqrt = (int) sqrt($product);
                            $isPerfectSquare = ($sqrt * $sqrt === $product);
                            $isMultipleOfTen = ($product % 10 === 0);

                            $cellClass = '';
                            if ($isPerfectSquare) {
                                $cellClass = 'perfect-square';
                            } elseif ($isMultipleOfTen) {
                                $cellClass = 'mult-ten';
                            }
                            ?>
                            <td class="<?= $cellClass ?>">
                                <?= $col ?> &times; <?= $row ?> = <?= $product ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

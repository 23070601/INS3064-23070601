<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 02 — Exercise C: Prime Numbers (Bonus)
 */

/**
 * Determine whether an integer is a prime number.
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    $limit = (int) sqrt($n);
    for ($i = 2; $i <= $limit; $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

// Collect all prime numbers from 1 to 100
$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

$totalPrimes = count($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1 - 100)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 32px 16px; color: #1f2937; }
        .container { max-width: 640px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #0f172a; margin-top: 0; }
        .summary { font-size: 16px; margin-bottom: 18px; }
        .twin-note { color: #dc2626; font-weight: bold; }
        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }
        .prime-cell {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            border-radius: 8px;
            padding: 14px 8px;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }
        .prime-cell.twin {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Prime Numbers from 1 to 100</h1>
        <p class="summary">
            Total primes found: <strong><?= $totalPrimes ?></strong>
            &nbsp;|&nbsp; <span class="twin-note">Red cells = Twin primes (differ by 2)</span>
        </p>

        <div class="grid">
            <?php foreach ($primes as $p): ?>
                <?php
                // A prime p is part of a twin-prime pair if p - 2 or p + 2 is also prime
                $isTwin = isPrime($p - 2) || isPrime($p + 2);
                ?>
                <div class="prime-cell<?= $isTwin ? ' twin' : '' ?>">
                    <?= $p ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>

<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 01 — Exercise C: Time-based Greeting (Bonus)
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Get current hour in 24-hour format (0-23)
$hour = (int) date('G');
$formattedTime = date('H:i');

// Choose greeting message and theme colors based on the hour of the day
if ($hour >= 5 && $hour <= 11) {
    $greeting = 'Good Morning! ☀️';
    $bgColor = '#fef3c7';
    $textColor = '#78350f';
    $period = 'Morning (05:00 - 11:59)';
} elseif ($hour >= 12 && $hour <= 17) {
    $greeting = 'Good Afternoon! 🌤️';
    $bgColor = '#ffedd5';
    $textColor = '#7c2d12';
    $period = 'Afternoon (12:00 - 17:59)';
} elseif ($hour >= 18 && $hour <= 21) {
    $greeting = 'Good Evening! 🌅';
    $bgColor = '#ede9fe';
    $textColor = '#4c1d95';
    $period = 'Evening (18:00 - 21:59)';
} else {
    $greeting = 'Good Night! 🌙';
    $bgColor = '#1e293b';
    $textColor = '#f8fafc';
    $period = 'Night (22:00 - 04:59)';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: <?= $bgColor ?>;
            color: <?= $textColor ?>;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            text-align: center;
            padding: 40px 48px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(6px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }
        h1 {
            font-size: 2.4rem;
            margin: 0 0 12px;
        }
        p {
            font-size: 1.05rem;
            margin: 6px 0;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1><?= htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Current hour (24h): <strong><?= $hour ?></strong> (<?= htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8') ?>)</p>
        <p>Time period: <?= htmlspecialchars($period, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
</body>
</html>

<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 01 — Exercise B: Personal Info Page
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Store personal details in PHP variables
$name = 'Hoang Thu Hang';
$age = 21;
$hobbies = [
    'Web Development & UI Design',
    'Reading Technology Blogs',
    'Photography & Editing',
    'Listening to Music',
];

$currentDate = date('l, d F Y');
$currentTime = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            margin: 0;
            padding: 40px 20px;
        }
        .card {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }
        h1 {
            color: #2563eb;
            margin-top: 0;
        }
        .info-row {
            margin: 10px 0;
            font-size: 16px;
        }
        .label {
            font-weight: 600;
            color: #374151;
        }
        ul {
            padding-left: 20px;
            line-height: 1.7;
        }
        .timestamp {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid #e5e7eb;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Personal Information</h1>
        <section>
            <p class="info-row"><span class="label">Full Name:</span> <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
            <p class="info-row"><span class="label">Age:</span> <?php echo (int) $age; ?></p>

            <h2>Hobbies &amp; Interests</h2>
            <ul>
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?php echo htmlspecialchars($hobby, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="timestamp">
            <p><strong>Current Date:</strong> <?php echo htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Current Time:</strong> <?php echo htmlspecialchars($currentTime, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
</body>
</html>

<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 03 — Homework 03: Summary Page (Page 3 of 3)
 */

session_start();

// Handle Start Over action: destroy session and redirect to register.php
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Guard: only accessible if both registration and survey session data exist
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$reg = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Registration &amp; Survey Summary</h1>
        <p class="step-indicator">Step 3 of 3 &mdash; Completed</p>

        <div class="thank-you">
            Thank you, <?= htmlspecialchars($reg['full_name'], ENT_QUOTES, 'UTF-8') ?>! Your registration and survey have been recorded.
        </div>

        <div class="summary-box">
            <h2>Registration Details</h2>
            <p><strong>Full Name:</strong> <?= htmlspecialchars($reg['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($reg['email'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Age:</strong> <?= (int) $reg['age'] ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($reg['gender'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="summary-box">
            <h2>Survey Preferences</h2>
            <p><strong>Favorite Language:</strong> <?= htmlspecialchars($survey['language'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Experience Level:</strong> <?= htmlspecialchars($survey['experience'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Interests:</strong></p>
            <ul>
                <?php foreach ($survey['interests'] as $interest): ?>
                    <li><?= htmlspecialchars($interest, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a href="summary.php?action=reset" class="btn btn-secondary">Start Over</a>
    </div>
</body>
</html>

<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 03 — Exercise C: Login Form with Attempt Lockout (Bonus)
 */

session_start();

$validUser = 'admin';
$validPass = '123456';
$maxAttempts = 3;

// Handle reset action
if (isset($_GET['reset'])) {
    $_SESSION['attempts'] = 0;
    header('Location: login.php');
    exit;
}

if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
}

$attempts = (int) $_SESSION['attempts'];
$isLocked = $attempts >= $maxAttempts;
$loginMessage = '';
$loginError = false;

if ($isLocked) {
    $loginMessage = 'Account locked due to 3 failed login attempts. Please reset attempts to try again.';
    $loginError = true;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === $validUser && $password === $validPass) {
        $_SESSION['attempts'] = 0;
        $attempts = 0;
        $loginMessage = 'Login successful! Welcome, admin.';
        $loginError = false;
    } else {
        $attempts++;
        $_SESSION['attempts'] = $attempts;
        $isLocked = $attempts >= $maxAttempts;

        if ($isLocked) {
            $loginMessage = 'Account locked! You have reached 3 failed login attempts.';
        } else {
            $remaining = $maxAttempts - $attempts;
            $loginMessage = "Login failed. Invalid username or password. Remaining attempts: $remaining.";
        }
        $loginError = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Login Form</h1>

        <?php if ($loginMessage !== ''): ?>
            <div class="<?= $loginError ? 'error-message-box' : 'success-message' ?>">
                <?= htmlspecialchars($loginMessage, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <p>Failed login attempts: <strong><?= $attempts ?> / <?= $maxAttempts ?></strong></p>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="" <?= $isLocked ? 'disabled' : '' ?>>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" <?= $isLocked ? 'disabled' : '' ?>>
            </div>

            <button type="submit" <?= $isLocked ? 'disabled' : '' ?>>Login</button>
        </form>

        <p style="margin-top: 16px; text-align: center;">
            <a href="login.php?reset=1">Reset Attempts</a>
        </p>
    </div>
</body>
</html>

<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 03 — Homework 03: Registration Form (Page 1 of 3)
 */

session_start();

$errors = [];
$fullName = $_SESSION['registration']['full_name'] ?? '';
$email = $_SESSION['registration']['email'] ?? '';
$age = $_SESSION['registration']['age'] ?? '';
$gender = $_SESSION['registration']['gender'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $ageRaw = trim($_POST['age'] ?? '');
    $gender = $_POST['gender'] ?? '';

    // Server-side validation
    if ($fullName === '') {
        $errors['full_name'] = 'Full name is required.';
    }

    if ($email === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters.';
    }

    if ($confirmPassword === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($password !== $confirmPassword) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if ($ageRaw === '' || !ctype_digit($ageRaw)) {
        $errors['age'] = 'Please enter a valid integer age.';
    } else {
        $ageInt = (int) $ageRaw;
        if ($ageInt < 10 || $ageInt > 100) {
            $errors['age'] = 'Age must be between 10 and 100.';
        }
    }
    $age = $ageRaw;

    $allowedGenders = ['Male', 'Female', 'Other'];
    if (!in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Please select your gender.';
    }

    // Store validated registration data in session and redirect to survey.php
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'full_name' => $fullName,
            'email'     => $email,
            'age'       => (int) $ageRaw,
            'gender'    => $gender,
        ];

        header('Location: survey.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Registration Form</h1>
        <p class="step-indicator">Step 1 of 3 &mdash; Account Details</p>

        <form method="POST" action="register.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name"
                       value="<?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['full_name']) ? 'error' : '' ?>" required>
                <?php if (isset($errors['full_name'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['full_name'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="email">Email *</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['email']) ? 'error' : '' ?>" required>
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="password">Password (min 6 characters) *</label>
                <input type="password" id="password" name="password"
                       class="<?= isset($errors['password']) ? 'error' : '' ?>" minlength="6" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="confirm_password">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password"
                       class="<?= isset($errors['confirm_password']) ? 'error' : '' ?>" required>
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label class="field-label" for="age">Age (10–100) *</label>
                <input type="number" id="age" name="age" min="10" max="100"
                       value="<?= htmlspecialchars((string) $age, ENT_QUOTES, 'UTF-8') ?>"
                       class="<?= isset($errors['age']) ? 'error' : '' ?>" required>
                <?php if (isset($errors['age'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Gender *</span>
                <div class="inline-options">
                    <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                        <label>
                            <input type="radio" name="gender" value="<?= $option ?>"
                                   <?= $gender === $option ? 'checked' : '' ?>>
                            <?= $option ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['gender'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['gender'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Next: Survey &rarr;</button>
        </form>
    </div>
</body>
</html>

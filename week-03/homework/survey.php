<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Assignment: Week 03 — Homework 03: Survey Form (Page 2 of 3)
 */

session_start();

// Guard: only accessible if registration data exists in session
if (empty($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
$interestOptions = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML',
];

$errors = [];
$language = $_SESSION['survey']['language'] ?? 'PHP';
$experience = $_SESSION['survey']['experience'] ?? '';
$interests = $_SESSION['survey']['interests'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $interests = $_POST['interests'] ?? [];

    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Please select a valid programming language.';
    }

    if (!in_array($experience, $levels, true)) {
        $errors['experience'] = 'Please select your experience level.';
    }

    if (!is_array($interests)) {
        $interests = [];
    }
    $interests = array_values(array_intersect($interests, $interestOptions));

    if (count($interests) < 1) {
        $errors['interests'] = 'Please select at least one area of interest.';
    }

    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'   => $language,
            'experience' => $experience,
            'interests'  => $interests,
        ];

        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Developer Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Developer Survey</h1>
        <p class="step-indicator">Step 2 of 3 &mdash; Technical Preferences</p>

        <form method="POST" action="survey.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="language">Favorite Programming Language *</label>
                <select id="language" name="language" class="<?= isset($errors['language']) ? 'error' : '' ?>">
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $language === $lang ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lang, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['language'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Experience Level *</span>
                <div class="inline-options">
                    <?php foreach ($levels as $lvl): ?>
                        <label>
                            <input type="radio" name="experience" value="<?= htmlspecialchars($lvl, ENT_QUOTES, 'UTF-8') ?>"
                                   <?= $experience === $lvl ? 'checked' : '' ?>>
                            <?= htmlspecialchars($lvl, ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['experience'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Interests (select at least one) *</span>
                <div class="inline-options">
                    <?php foreach ($interestOptions as $opt): ?>
                        <label>
                            <input type="checkbox" name="interests[]" value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>"
                                   <?= in_array($opt, $interests, true) ? 'checked' : '' ?>>
                            <?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <div class="error-message"><?= htmlspecialchars($errors['interests'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn">Next: Summary &rarr;</button>
        </form>
    </div>
</body>
</html>

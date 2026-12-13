<?php
/*
 * Name: Hoang Thu Hang
 * Student ID: 23070601
 * Course: INS3064 — Multimedia Design and Web Development
 * Assignment: Week 01 — Homework 01: Personal Portfolio
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal data stored in PHP variables
$fullName = 'Hoang Thu Hang';
$studentId = '23070601';
$university = 'VNU International School (VNU-IS)';
$major = 'Management Information Systems';
$bio = "I am an undergraduate student at $university majoring in $major. "
     . "I enjoy building clean, user-friendly web applications and designing well-structured relational databases. "
     . "This portfolio introduces my academic background, technical skills, and personal interests.";

$education = [
    [
        'school' => 'VNU International School — Vietnam National University, Hanoi',
        'program' => 'B.S. in Management Information Systems',
        'period' => '2023 – Present',
    ],
    [
        'school' => 'High School',
        'program' => 'Natural Sciences Track',
        'period' => '2020 – 2023',
    ],
];

$skills = [
    ['name' => 'HTML5 & CSS3', 'level' => 'Intermediate'],
    ['name' => 'PHP 8', 'level' => 'Intermediate'],
    ['name' => 'MySQL & Database Design', 'level' => 'Intermediate'],
    ['name' => 'Git & GitHub', 'level' => 'Beginner'],
    ['name' => 'UI/UX Prototyping (Figma)', 'level' => 'Beginner'],
];

$hobbies = [
    'Designing clean web interfaces',
    'Solving SQL database puzzles',
    'Photography and digital media',
    'Reading books and listening to acoustic music',
];

$lastUpdated = date('d M Y, H:i');
$headerTitle = $fullName . ' (' . $studentId . ')';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($headerTitle, ENT_QUOTES, 'UTF-8') ?> — Portfolio</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            line-height: 1.6;
        }
        header {
            background: linear-gradient(135deg, #1d4ed8, #0f172a);
            color: #ffffff;
            padding: 40px 20px;
        }
        .header-inner {
            max-width: 860px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }
        .avatar {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 3px solid rgba(255, 255, 255, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 700;
            flex-shrink: 0;
        }
        .header-text h1 {
            margin: 0 0 4px;
            font-size: 1.9rem;
        }
        .subtitle {
            margin: 0;
            color: #cbd5e1;
            font-size: 0.98rem;
        }
        main {
            max-width: 860px;
            margin: 28px auto;
            padding: 0 20px;
            display: grid;
            gap: 20px;
        }
        section.card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        }
        section.card h2 {
            margin-top: 0;
            color: #1d4ed8;
            font-size: 1.25rem;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 8px;
        }
        .edu-item {
            margin-bottom: 14px;
        }
        .edu-item:last-child {
            margin-bottom: 0;
        }
        .edu-school {
            font-weight: 600;
            color: #0f172a;
        }
        .edu-meta {
            color: #64748b;
            font-size: 0.92rem;
        }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .skill-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            background: #f8fafc;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .badge {
            font-size: 0.8rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1e40af;
        }
        ul.hobbies {
            margin: 0;
            padding-left: 20px;
        }
        footer {
            max-width: 860px;
            margin: 0 auto 36px;
            padding: 0 20px;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <!-- Profile photo placeholder using student initials -->
            <div class="avatar" aria-label="Profile photo placeholder">HTH</div>
            <div class="header-text">
                <h1><?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="subtitle">
                    Student ID: <?= htmlspecialchars($studentId, ENT_QUOTES, 'UTF-8') ?> ·
                    <?= htmlspecialchars($major, ENT_QUOTES, 'UTF-8') ?> ·
                    <?= htmlspecialchars($university, ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        </div>
    </header>

    <main>
        <section class="card">
            <h2>About Me</h2>
            <p><?= htmlspecialchars($bio, ENT_QUOTES, 'UTF-8') ?></p>
        </section>

        <section class="card">
            <h2>Education History</h2>
            <?php foreach ($education as $item): ?>
                <div class="edu-item">
                    <div class="edu-school"><?= htmlspecialchars($item['school'], ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="edu-meta">
                        <?= htmlspecialchars($item['program'], ENT_QUOTES, 'UTF-8') ?> ·
                        <?= htmlspecialchars($item['period'], ENT_QUOTES, 'UTF-8') ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <h2>Technical Skills</h2>
            <div class="skills-grid">
                <?php foreach ($skills as $skill): ?>
                    <div class="skill-box">
                        <span><?= htmlspecialchars($skill['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="badge"><?= htmlspecialchars($skill['level'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="card">
            <h2>Hobbies &amp; Interests</h2>
            <ul class="hobbies">
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?= htmlspecialchars($hobby, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
    </main>

    <footer>
        <p>Last updated: <?= htmlspecialchars($lastUpdated, ENT_QUOTES, 'UTF-8') ?></p>
    </footer>
</body>
</html>

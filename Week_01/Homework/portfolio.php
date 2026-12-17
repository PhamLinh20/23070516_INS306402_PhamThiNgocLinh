<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 01 - Personal Portfolio Page
 * ============================================================================
 */

// ----------------------------------------------------------------------------
// 1. PERSONAL INFORMATION VARIABLES
// ----------------------------------------------------------------------------
$fullName        = "Pham Thi Ngoc Linh";
$studentId       = "23070516";
$major           = "Management Information Systems (MIS)";
$university      = "VNU - International School (VNU-IS)";
$location        = "Hanoi, Vietnam";
$email           = "23070516@vnu.edu.vn";
$avatarInitials  = "NL"; // Profile photo placeholder (no real image needed)

// Variable interpolation and string concatenation
$headline = "Final-year {$major} student at {$university}";
$bio = "I am a " . $major . " student interested in Manual Testing. I enjoy testing web apps, working with SQL, and learning through school projects.";

// ----------------------------------------------------------------------------
// 2. EDUCATION HISTORY (At least 2 entries)
// ----------------------------------------------------------------------------
$education = [
    [
        'school' => 'VNU - International School (VNU-IS), Hanoi',
        'degree' => 'Bachelor of Science in Management Information Systems',
        'period' => '2023 – 2027 (Expected)',
        'note'   => 'Relevant coursework: Database Systems, PHP & MySQL Web Development, Supply Chain Management.'
    ],
    [
        'school' => 'Bach Dang High School (K59)',
        'degree' => 'High School Diploma',
        'period' => '2020 – 2023',
        'note'   => 'Completed high school studies as part of the K59 cohort with a strong foundation in math and informatics.'
    ]
];

// ----------------------------------------------------------------------------
// 3. TECHNICAL SKILLS (At least 4 entries with self-assessed proficiency)
// ----------------------------------------------------------------------------
$skills = [
    ['name' => 'SQL & MySQL Database Design', 'level' => 'Beginner', 'percent' => 45],
    ['name' => 'PHP & HTML/CSS Web Development', 'level' => 'Beginner', 'percent' => 45],
    ['name' => 'Jira & Manual Software Testing', 'level' => 'Intermediate', 'percent' => 75],
    ['name' => 'API Testing & Test Case Design', 'level' => 'Intermediate', 'percent' => 70],
    ['name' => 'Figma, draw.io & Technical Documentation', 'level' => 'Intermediate', 'percent' => 75],
];

// ----------------------------------------------------------------------------
// 4. HOBBIES & INTERESTS (Requirement: at least 3 entries)
// ----------------------------------------------------------------------------
$hobbies = [
    ['icon' => '🛵', 'title' => 'Traveling & Food', 'desc' => 'Discovering new destinations and trying local food with friends.'],
    ['icon' => '🎬', 'title' => 'Short Dramas', 'desc' => 'Unwinding with engaging drama series after busy study sessions.'],
    ['icon' => '🎧', 'title' => 'Music & Chill', 'desc' => 'Listening to favorite playlists to relax and stay focused while studying.'],
];

// ----------------------------------------------------------------------------
// 5. DYNAMIC TIMESTAMP (Required format: d M Y, H:i)
// ----------------------------------------------------------------------------
date_default_timezone_set('Asia/Ho_Chi_Minh');
$lastUpdated = date('d M Y, H:i');
$footerText  = "Portfolio created by " . $fullName . " (ID: " . $studentId . ")";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($fullName) ?> — Portfolio</title>
    <style>
        /* Reset & Base Styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            line-height: 1.6;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1.25rem;
        }

        /* Header / Hero Section */
        header {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #ffffff;
            padding: 3rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.15);
        }

        .hero {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .avatar-box {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.18);
            border: 3px solid rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.4rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #ffffff;
            flex-shrink: 0;
        }

        .hero-info h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .hero-info .headline {
            font-size: 1.05rem;
            color: #dbeafe;
            margin-bottom: 0.75rem;
        }

        .meta-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .meta-badge {
            background-color: rgba(255, 255, 255, 0.16);
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.85rem;
        }

        /* Card Sections */
        main {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 1.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        }

        .card h2 {
            font-size: 1.3rem;
            color: #1e3a8a;
            border-bottom: 2px solid #eff6ff;
            padding-bottom: 0.5rem;
            margin-bottom: 1.15rem;
        }

        .bio-text {
            color: #334155;
            font-size: 0.98rem;
        }

        /* Education Timeline */
        .edu-item {
            padding-left: 1rem;
            border-left: 3px solid #2563eb;
            margin-bottom: 1.25rem;
        }

        .edu-item:last-child {
            margin-bottom: 0;
        }

        .edu-item h3 {
            font-size: 1.05rem;
            color: #0f172a;
        }

        .edu-period {
            display: inline-block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #2563eb;
            margin: 0.15rem 0 0.35rem 0;
        }

        .edu-item p {
            font-size: 0.92rem;
            color: #475569;
        }

        /* Technical Skills */
        .skill-item {
            margin-bottom: 1rem;
        }

        .skill-item:last-child {
            margin-bottom: 0;
        }

        .skill-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.35rem;
            font-size: 0.94rem;
        }

        .skill-name {
            font-weight: 600;
            color: #1e293b;
        }

        .skill-level {
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.1rem 0.55rem;
            border-radius: 999px;
            background-color: #eff6ff;
            color: #1d4ed8;
        }

        .skill-bar-bg {
            width: 100%;
            height: 8px;
            background-color: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .skill-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
            border-radius: 999px;
        }

        /* Hobbies Grid */
        .hobbies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }

        .hobby-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 1rem;
        }

        .hobby-icon {
            font-size: 1.6rem;
            margin-bottom: 0.4rem;
            display: block;
        }

        .hobby-box h3 {
            font-size: 0.98rem;
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

        .hobby-box p {
            font-size: 0.86rem;
            color: #64748b;
        }

        /* Footer */
        footer {
            background-color: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 1.5rem 0;
            font-size: 0.88rem;
        }

        footer .timestamp {
            color: #93c5fd;
            font-weight: 600;
            margin-top: 0.35rem;
        }

        /* Mobile Adjustment */
        @media (max-width: 600px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }
            .meta-badges {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="container hero">
            <div class="avatar-box" aria-label="Profile Photo Placeholder">
                <?= htmlspecialchars($avatarInitials) ?>
            </div>
            <div class="hero-info">
                <h1><?= htmlspecialchars($fullName) ?></h1>
                <p class="headline"><?= htmlspecialchars($headline) ?></p>
                <div class="meta-badges">
                    <span class="meta-badge">🎓 ID: <?= htmlspecialchars($studentId) ?></span>
                    <span class="meta-badge">📍 <?= htmlspecialchars($location) ?></span>
                    <span class="meta-badge">✉️ <?= htmlspecialchars($email) ?></span>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <!-- About Me Section -->
        <section class="card">
            <h2>👋 About Me</h2>
            <p class="bio-text"><?= htmlspecialchars($bio) ?></p>
        </section>

        <!-- Education Section -->
        <section class="card">
            <h2>🎓 Education History</h2>
            <?php foreach ($education as $edu): ?>
                <article class="edu-item">
                    <h3><?= htmlspecialchars($edu['school']) ?></h3>
                    <span class="edu-period"><?= htmlspecialchars($edu['period']) ?></span>
                    <p><strong><?= htmlspecialchars($edu['degree']) ?></strong></p>
                    <p><?= htmlspecialchars($edu['note']) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <!-- Technical Skills Section -->
        <section class="card">
            <h2>🛠️ Technical Skills</h2>
            <?php foreach ($skills as $skill): ?>
                <div class="skill-item">
                    <div class="skill-header">
                        <span class="skill-name"><?= htmlspecialchars($skill['name']) ?></span>
                        <span class="skill-level"><?= htmlspecialchars($skill['level']) ?></span>
                    </div>
                    <div class="skill-bar-bg">
                        <div class="skill-bar-fill" style="width: <?= (int)$skill['percent'] ?>%;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <!-- Hobbies & Interests Section -->
        <section class="card">
            <h2>✨ Hobbies &amp; Interests</h2>
            <div class="hobbies-grid">
                <?php foreach ($hobbies as $hobby): ?>
                    <div class="hobby-box">
                        <span class="hobby-icon"><?= $hobby['icon'] ?></span>
                        <h3><?= htmlspecialchars($hobby['title']) ?></h3>
                        <p><?= htmlspecialchars($hobby['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p><?= htmlspecialchars($footerText) ?></p>
            <p class="timestamp">Last updated: <?= $lastUpdated ?></p>
        </div>
    </footer>

</body>
</html>
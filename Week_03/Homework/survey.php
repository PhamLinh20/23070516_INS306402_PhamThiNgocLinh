<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 03 - Registration & Survey Forms
 * File:          survey.php - Survey Form with Session Protection
 * ============================================================================
 */

session_start();

// Allow access only if registration data exists in the session
if (empty($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$errors = [];
$allowed_languages = ['PHP', 'JavaScript', 'Python', 'Java', 'C++', 'Other'];
$allowed_levels    = ['Beginner', 'Intermediate', 'Advanced'];
$allowed_interests = [
    'Web Development',
    'Mobile Apps',
    'Data Science',
    'Cybersecurity',
    'AI/ML'
];

$language   = $_POST['language'] ?? 'PHP';
$experience = $_POST['experience'] ?? 'Beginner';
$interests  = $_POST['interests'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_array($interests)) {
        $interests = [];
    }

    // Filter inputs against allowed whitelists
    $language   = in_array($language, $allowed_languages, true) ? $language : 'Other';
    $experience = in_array($experience, $allowed_levels, true) ? $experience : 'Beginner';
    $selected_interests = array_values(array_intersect($interests, $allowed_interests));

    // Validate that at least one interest is selected
    if (empty($selected_interests)) {
        $errors['interests'] = 'Please select at least one interest.';
    }

    // If valid, merge survey data into session and redirect to summary.php
    if (empty($errors)) {
        $_SESSION['survey'] = [
            'language'   => $language,
            'experience' => $experience,
            'interests'  => $selected_interests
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
    <title>Step 2: Survey — INS3064</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        body {
            background-color: #f1f5f9;
            color: #1e293b;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        .step-badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        h1 {
            font-size: 1.5rem;
            margin-bottom: 0.35rem;
            color: #0f172a;
        }
        .subtitle {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        label.field-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.45rem;
            color: #334155;
        }
        select {
            width: 100%;
            padding: 0.65rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            background-color: #fff;
        }
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .radio-group {
            display: flex;
            gap: 1.25rem;
            flex-wrap: wrap;
        }
        .radio-group label,
        .checkbox-group label {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.92rem;
            cursor: pointer;
        }
        .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
            padding: 0.75rem;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
        }
        .error-msg {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 0.35rem;
            display: block;
        }
        .btn-group {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }
        .btn-primary {
            flex: 2;
            padding: 0.75rem;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
        .btn-secondary {
            flex: 1;
            padding: 0.75rem;
            background-color: #e2e8f0;
            color: #334155;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: center;
        }
        .btn-secondary:hover {
            background-color: #cbd5e1;
        }
        .footer-note {
            text-align: center;
            font-size: 0.8rem;
            color: #94a3b8;
            margin-top: 1.25rem;
        }
    </style>
</head>
<body>

<div class="card">
    <span class="step-badge">Step 2 of 3</span>
    <h1>Quick Survey</h1>
    <p class="subtitle">
        Hi <strong><?= htmlspecialchars($_SESSION['registration']['name'], ENT_QUOTES, 'UTF-8') ?></strong>, tell us a bit about your tech preferences.
    </p>

    <form method="POST" action="survey.php" novalidate>
        <!-- Favorite Programming Language -->
        <div class="form-group">
            <label for="language" class="field-label">Favorite Programming Language</label>
            <select id="language" name="language">
                <?php foreach ($allowed_languages as $lang): ?>
                    <option value="<?= htmlspecialchars($lang) ?>" <?= $language === $lang ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lang) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Experience Level -->
        <div class="form-group">
            <label class="field-label">Experience Level</label>
            <div class="radio-group">
                <?php foreach ($allowed_levels as $lvl): ?>
                    <label>
                        <input type="radio" name="experience" value="<?= htmlspecialchars($lvl) ?>" <?= $experience === $lvl ? 'checked' : '' ?>>
                        <?= htmlspecialchars($lvl) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Interests -->
        <div class="form-group">
            <label class="field-label">Interests * (Select at least one)</label>
            <div class="checkbox-group">
                <?php foreach ($allowed_interests as $item): ?>
                    <label>
                        <input
                            type="checkbox"
                            name="interests[]"
                            value="<?= htmlspecialchars($item) ?>"
                            <?= in_array($item, $interests, true) ? 'checked' : '' ?>
                        >
                        <?= htmlspecialchars($item) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['interests'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['interests']) ?></span>
            <?php endif; ?>
        </div>

        <div class="btn-group">
            <a href="register.php" class="btn-secondary">← Back</a>
            <button type="submit" class="btn-primary">Submit &amp; View Summary →</button>
        </div>
    </form>

    <p class="footer-note">INS3064 — Homework 03 | Pham Thi Ngoc Linh (23070516)</p>
</div>

</body>
</html>
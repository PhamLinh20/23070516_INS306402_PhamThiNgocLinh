<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 03 - Registration & Survey Forms
 * File:          summary.php - Display Session Data & Reset Flow
 * ============================================================================
 */

session_start();

// Handle "Start Over" action: clear and destroy session, then redirect back
if (isset($_GET['action']) && $_GET['action'] === 'restart') {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Allow access only if both registration and survey data exist in session
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$reg    = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Summary — INS3064</title>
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
            max-width: 560px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
        }
        .step-badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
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
        .thank-you {
            background-color: #ecfdf5;
            border-left: 4px solid #10b981;
            color: #065f46;
            padding: 0.9rem 1rem;
            border-radius: 6px;
            margin: 1rem 0 1.5rem 0;
            font-size: 0.95rem;
        }
        .section {
            margin-bottom: 1.5rem;
        }
        .section h2 {
            font-size: 1.05rem;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 0.4rem;
            margin-bottom: 0.75rem;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }
        .summary-table th {
            text-align: left;
            color: #64748b;
            font-weight: 600;
            width: 42%;
            padding: 0.45rem 0;
        }
        .summary-table td {
            color: #0f172a;
            padding: 0.45rem 0;
        }
        .tag {
            display: inline-block;
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin: 0.15rem 0.25rem 0.15rem 0;
        }
        .btn-restart {
            display: block;
            width: 100%;
            text-align: center;
            padding: 0.75rem;
            background-color: #475569;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: background-color 0.15s ease;
        }
        .btn-restart:hover {
            background-color: #334155;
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
    <span class="step-badge">Step 3 of 3 — Complete</span>
    <h1>Registration Summary</h1>

    <div class="thank-you">
        Thank you, <strong><?= htmlspecialchars($reg['name'], ENT_QUOTES, 'UTF-8') ?></strong>! Your registration and survey responses have been successfully recorded.
    </div>

    <!-- Registration Details -->
    <div class="section">
        <h2>Registration Information</h2>
        <table class="summary-table">
            <tr>
                <th>Full Name</th>
                <td><?= htmlspecialchars($reg['name'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?= htmlspecialchars($reg['email'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Age</th>
                <td><?= (int)$reg['age'] ?></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td><?= htmlspecialchars($reg['gender'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        </table>
    </div>

    <!-- Survey Details -->
    <div class="section">
        <h2>Survey Preferences</h2>
        <table class="summary-table">
            <tr>
                <th>Favorite Language</th>
                <td><?= htmlspecialchars($survey['language'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Experience Level</th>
                <td><?= htmlspecialchars($survey['experience'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <th>Interests</th>
                <td>
                    <?php foreach ($survey['interests'] as $interest): ?>
                        <span class="tag"><?= htmlspecialchars($interest, ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endforeach; ?>
                </td>
            </tr>
        </table>
    </div>

    <a href="summary.php?action=restart" class="btn-restart">Start Over</a>

    <p class="footer-note">INS3064 — Homework 03 | Pham Thi Ngoc Linh (23070516)</p>
</div>

</body>
</html>
<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 03 - Registration & Survey Forms
 * ============================================================================
 */

session_start();

$errors = [];

// Preserve previously entered values on validation failure (excluding passwords)
$name   = '';
$email  = '';
$age    = '';
$gender = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name             = trim($_POST['name'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $age              = trim($_POST['age'] ?? '');
    $gender           = $_POST['gender'] ?? '';

    // 1. Validate Full Name
    if ($name === '') {
        $errors['name'] = 'Full Name is required.';
    }

    // 2. Validate Email format
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // 3. Validate Password (minimum 6 characters)
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'Password must be at least 6 characters long.';
    }

    // 4. Validate Confirm Password matches Password
    if ($confirm_password === '') {
        $errors['confirm_password'] = 'Please confirm your password.';
    } elseif ($confirm_password !== $password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // 5. Validate Age (must be between 10 and 100)
    if ($age === '') {
        $errors['age'] = 'Age is required.';
    } elseif (!ctype_digit($age) || (int)$age < 10 || (int)$age > 100) {
        $errors['age'] = 'Age must be a number between 10 and 100.';
    }

    // 6. Validate Gender selection
    $allowed_genders = ['Male', 'Female', 'Other'];
    if ($gender === '' || !in_array($gender, $allowed_genders, true)) {
        $errors['gender'] = 'Please select a gender.';
    }

    // If validation passes, save data to session and redirect to survey.php
    if (empty($errors)) {
        $_SESSION['registration'] = [
            'name'   => $name,
            'email'  => $email,
            'age'    => (int)$age,
            'gender' => $gender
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
    <title>Step 1: Registration — INS3064</title>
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
            margin-bottom: 1.15rem;
        }
        label.field-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #334155;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"] {
            width: 100%;
            padding: 0.65rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.95rem;
            transition: border-color 0.15s ease;
        }
        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .radio-group {
            display: flex;
            gap: 1.25rem;
            margin-top: 0.35rem;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.92rem;
            cursor: pointer;
        }
        .error-msg {
            color: #dc2626;
            font-size: 0.82rem;
            margin-top: 0.3rem;
            display: block;
        }
        .input-error {
            border-color: #dc2626 !important;
        }
        .btn-primary {
            width: 100%;
            padding: 0.75rem;
            background-color: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 0.5rem;
            transition: background-color 0.15s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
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
    <span class="step-badge">Step 1 of 3</span>
    <h1>Create Account</h1>
    <p class="subtitle">Please fill in your personal details to continue to the survey.</p>

    <form method="POST" action="register.php" novalidate>
        <!-- Full Name -->
        <div class="form-group">
            <label for="name" class="field-label">Full Name *</label>
            <input
                type="text"
                id="name"
                name="name"
                class="<?= isset($errors['name']) ? 'input-error' : '' ?>"
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['name'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['name']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="field-label">Email Address *</label>
            <input
                type="email"
                id="email"
                name="email"
                class="<?= isset($errors['email']) ? 'input-error' : '' ?>"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['email'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['email']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="field-label">Password * (min 6 characters)</label>
            <input
                type="password"
                id="password"
                name="password"
                class="<?= isset($errors['password']) ? 'input-error' : '' ?>"
                minlength="6"
                required
            >
            <?php if (isset($errors['password'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['password']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="confirm_password" class="field-label">Confirm Password *</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="<?= isset($errors['confirm_password']) ? 'input-error' : '' ?>"
                required
            >
            <?php if (isset($errors['confirm_password'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['confirm_password']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Age -->
        <div class="form-group">
            <label for="age" class="field-label">Age * (10–100)</label>
            <input
                type="number"
                id="age"
                name="age"
                min="10"
                max="100"
                class="<?= isset($errors['age']) ? 'input-error' : '' ?>"
                value="<?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <?php if (isset($errors['age'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['age']) ?></span>
            <?php endif; ?>
        </div>

        <!-- Gender -->
        <div class="form-group">
            <label class="field-label">Gender *</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="gender" value="Male" <?= $gender === 'Male' ? 'checked' : '' ?> required>
                    Male
                </label>
                <label>
                    <input type="radio" name="gender" value="Female" <?= $gender === 'Female' ? 'checked' : '' ?>>
                    Female
                </label>
                <label>
                    <input type="radio" name="gender" value="Other" <?= $gender === 'Other' ? 'checked' : '' ?>>
                    Other
                </label>
            </div>
            <?php if (isset($errors['gender'])): ?>
                <span class="error-msg"><?= htmlspecialchars($errors['gender']) ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn-primary">Next: Survey →</button>
    </form>

    <p class="footer-note">INS3064 — Homework 03 | Pham Thi Ngoc Linh (23070516)</p>
</div>

</body>
</html>
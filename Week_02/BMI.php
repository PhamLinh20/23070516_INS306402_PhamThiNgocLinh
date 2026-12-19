<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Date: 2026-12-20
 * Assignment: INS3064 - Week 02 - Exercise A (BMI Calculator)
 */

$height = '';
$weight = '';$bmi = null;
$assessment = '';$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $height = trim($_POST['height'] ?? '');
    $weight = trim($_POST['weight'] ?? '');

    if (!is_numeric($height) || !is_numeric($weight) || (float)$height <= 0 || (float) $weight <= 0) {$error = 'Please enter valid positive numbers for height and weight.';
    } else {
        $height = (float)$height;
        $weight = (float)$weight;
        $bmi = round($weight / ($height ** 2), 2);

        if ($bmi < 18.5) {$assessment = 'Underweight';
        } elseif ($bmi < 25) {$assessment = 'Normal weight';
        } elseif ($bmi < 30) {$assessment = 'Overweight';
        } else {
            $assessment = 'Obese';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        :root {
            --ink: #19324a;
            --muted: #63758a;
            --accent: #e06b3c;
            --accent-dark: #bb4d23;
            --line: #dbe4ec;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            color: var(--ink);
            background: linear-gradient(135deg, #f7efe3, #dcebf0);
            font-family: "Trebuchet MS", Verdana, sans-serif;
        }

        .calculator {
            width: min(100%, 460px);
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 22px 55px rgba(25, 50, 74, 0.16);
        }

        .eyebrow {
            margin: 0 0 8px;
            color: var(--accent);
            font-size: 0.75rem;
            font-weight: bold;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-family: Georgia, serif;
            font-size: clamp(2rem, 7vw, 2.8rem);
            line-height: 1.05;
        }

        .intro {
            margin: 12px 0 28px;
            color: var(--muted);
            line-height: 1.5;
        }

        form {
            display: grid;
            gap: 18px;
        }

        .field {
            display: grid;
            gap: 7px;
        }

        label {
            font-size: 0.9rem;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid var(--line);
            border-radius: 9px;
            color: var(--ink);
            background: #fbfcfd;
            font: inherit;
            font-size: 1rem;
        }

        input:focus {
            outline: 3px solid rgba(224, 107, 60, 0.2);
            border-color: var(--accent);
        }

        button {
            margin-top: 4px;
            padding: 14px 18px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: var(--accent);
            cursor: pointer;
            font: inherit;
            font-weight: bold;
            transition: background 160ms ease, transform 160ms ease;
        }

        button:hover {
            background: var(--accent-dark);
            transform: translateY(-1px);
        }

        .result,
        .error {
            margin: 24px 0 0;
            padding: 18px;
            border-radius: 10px;
        }

        .result {
            border-left: 4px solid var(--accent);
            background: #fff4ed;
        }

        .result p,
        .error {
            margin: 0;
        }

        .result p + p {
            margin-top: 7px;
        }

        .error {
            color: #9b351f;
            background: #fff0ed;
        }

        @media (max-width: 480px) {
            .calculator {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <main class="calculator">
        <p class="eyebrow">Health check</p>
        <h1>BMI Calculator</h1>
        <p class="intro">Enter your height and weight to see your body mass index.</p>

        <form method="post">
            <div class="field">
                <label for="height">Height (m)</label>
                <input type="number" id="height" name="height" step="0.01" min="0.01" value="<?= htmlspecialchars((string) $height) ?>" required>
            </div>

            <div class="field">
                <label for="weight">Weight (kg)</label>
                <input type="number" id="weight" name="weight" step="0.1" min="0.1" value="<?= htmlspecialchars((string) $weight) ?>" required>
            </div>

            <button type="submit">Calculate BMI</button>
        </form>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php elseif ($bmi !== null): ?>
            <section class="result" aria-live="polite">
                <p><strong>Height:</strong> <?= htmlspecialchars((string) $height) ?> m</p>
                <p><strong>Weight:</strong> <?= htmlspecialchars((string) $weight) ?> kg</p>
                <p><strong>BMI:</strong> <?= $bmi ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars($assessment) ?></p>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 03 - Exercise B (Calculator Form)
 */

$firstNumber = '';
$secondNumber = '';
$operation = '+';
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$firstNumber = trim($_POST['first_number'] ?? '');
	$secondNumber = trim($_POST['second_number'] ?? '');
	$operation = $_POST['operation'] ?? '+';

	if ($firstNumber === '' || !is_numeric($firstNumber)) {
		$error = 'Please enter a valid first number.';
	} elseif ($secondNumber === '' || !is_numeric($secondNumber)) {
		$error = 'Please enter a valid second number.';
	} elseif (!in_array($operation, ['+', '-', '*', '/'], true)) {
		$error = 'Please select a valid operation.';
	} elseif ($operation === '/' && (float) $secondNumber === 0.0) {
		$error = 'Division by zero is not allowed.';
	} else {
		$firstNumber = (float) $firstNumber;
		$secondNumber = (float) $secondNumber;

		switch ($operation) {
			case '+':
				$result = $firstNumber + $secondNumber;
				break;
			case '-':
				$result = $firstNumber - $secondNumber;
				break;
			case '*':
				$result = $firstNumber * $secondNumber;
				break;
			case '/':
				$result = $firstNumber / $secondNumber;
				break;
		}
	}
}

function displayValue(string|float $value): string
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Calculator Form</title>
	<style>
		* { box-sizing: border-box; }
		body {
			min-height: 100vh;
			margin: 0;
			padding: 24px;
			display: grid;
			place-items: center;
			color: #243447;
			background: linear-gradient(135deg, #e8f3f1, #f7eadf);
			font-family: "Trebuchet MS", Verdana, sans-serif;
		}
		.calculator {
			width: min(100%, 480px);
			padding: 36px;
			border-radius: 16px;
			background: #fff;
			box-shadow: 0 20px 50px rgba(36, 52, 71, 0.16);
		}
		h1 { margin: 0 0 8px; font-family: Georgia, serif; }
		.intro { margin: 0 0 26px; color: #657789; line-height: 1.5; }
		form { display: grid; gap: 18px; }
		.field { display: grid; gap: 7px; }
		label { font-weight: bold; }
		input, select {
			width: 100%;
			padding: 12px 14px;
			border: 1px solid #d4dfe5;
			border-radius: 8px;
			color: #243447;
			background: #fcfdfd;
			font: inherit;
			font-size: 1rem;
		}
		input:focus, select:focus { outline: 3px solid rgba(40, 138, 126, 0.2); border-color: #288a7e; }
		button {
			padding: 13px 18px;
			border: 0;
			border-radius: 8px;
			color: #fff;
			background: #288a7e;
			cursor: pointer;
			font: inherit;
			font-weight: bold;
		}
		button:hover { background: #1f6f66; }
		.result, .error { margin: 24px 0 0; padding: 16px; border-radius: 8px; }
		.result { color: #145c4a; background: #e4f5ed; }
		.result p, .error { margin: 0; }
		.result strong { font-size: 1.3rem; }
		.error { color: #8c2f25; background: #fcebea; }
		@media (max-width: 480px) { .calculator { padding: 28px 22px; } }
	</style>
</head>
<body>
	<main class="calculator">
		<h1>Simple Calculator</h1>
		<p class="intro">Enter two numbers and choose an operation.</p>

		<form method="post">
			<div class="field">
				<label for="first_number">First number</label>
				<input type="number" id="first_number" name="first_number" step="any" value="<?= displayValue($firstNumber) ?>" required>
			</div>

			<div class="field">
				<label for="operation">Operation</label>
				<select id="operation" name="operation">
					<option value="+" <?= $operation === '+' ? 'selected' : '' ?>>Addition (+)</option>
					<option value="-" <?= $operation === '-' ? 'selected' : '' ?>>Subtraction (-)</option>
					<option value="*" <?= $operation === '*' ? 'selected' : '' ?>>Multiplication (*)</option>
					<option value="/" <?= $operation === '/' ? 'selected' : '' ?>>Division (/)</option>
				</select>
			</div>

			<div class="field">
				<label for="second_number">Second number</label>
				<input type="number" id="second_number" name="second_number" step="any" value="<?= displayValue($secondNumber) ?>" required>
			</div>

			<button type="submit">Calculate</button>
		</form>

		<?php if ($error !== ''): ?>
			<p class="error" role="alert"><?= displayValue($error) ?></p>
		<?php elseif ($result !== null): ?>
			<section class="result" role="status">
				<p><?= displayValue($firstNumber) ?> <?= displayValue($operation) ?> <?= displayValue($secondNumber) ?> = <strong><?= number_format($result, 6, '.', '') + 0 ?></strong></p>
			</section>
		<?php endif; ?>
	</main>
</body>
</html>
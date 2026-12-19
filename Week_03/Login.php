<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 03 - Exercise C (Login Form)
 */

session_start();

$validUser = 'admin';
$validPass = '123456';
$maxAttempts = 3;

// Initialize attempts counter in session
if (!isset($_SESSION['attempts'])) {
	$_SESSION['attempts'] = 0;
}

// Handle "Reset Attempts" link
if (isset($_GET['reset'])) {
	$_SESSION['attempts'] = 0;
	header('Location: login.php');
	exit;
}

$username = '';
$message = '';
$messageType = '';
$isLocked = $_SESSION['attempts'] >= $maxAttempts;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if ($isLocked) {
		$message = 'Account locked after 3 failed attempts. Please click "Reset Attempts" to try again.';
		$messageType = 'error';
	} else {
		$username = trim($_POST['username'] ?? '');
		$password = $_POST['password'] ?? '';

		if ($username === $validUser && $password === $validPass) {
			$_SESSION['attempts'] = 0;
			$isLocked = false;
			$message = 'Login successful. Welcome, ' . $username . '!';
			$messageType = 'success';
		} else {
			$_SESSION['attempts']++;
			$remaining = $maxAttempts - $_SESSION['attempts'];
			if ($remaining <= 0) {
				$isLocked = true;
				$message = 'Account locked after 3 failed attempts.';
			} else {
				$message = "Login failed. You have {$remaining} attempt(s) remaining.";
			}
			$messageType = 'error';
		}
	}
}

function displayValue(string $value): string
{
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login Form</title>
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
		.login-card {
			width: min(100%, 420px);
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
		input {
			width: 100%;
			padding: 12px 14px;
			border: 1px solid #d4dfe5;
			border-radius: 8px;
			color: #243447;
			background: #fcfdfd;
			font: inherit;
			font-size: 1rem;
		}
		input:focus { outline: 3px solid rgba(40, 138, 126, 0.2); border-color: #288a7e; }
		input:disabled, button:disabled { background: #e9eef2; color: #8c9aa8; cursor: not-allowed; }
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
		button:hover:not(:disabled) { background: #1f6f66; }
		.message, .attempts { margin: 20px 0 0; padding: 14px 16px; border-radius: 8px; }
		.message { color: #145c4a; background: #e4f5ed; }
		.message.error { color: #8c2f25; background: #fcebea; }
		.attempts {
			display: flex;
			justify-content: space-between;
			align-items: center;
			color: #657789;
			background: #f1f5f6;
			font-size: 0.92rem;
		}
		.reset-link { color: #288a7e; font-weight: bold; text-decoration: none; }
		.reset-link:hover { text-decoration: underline; }
		@media (max-width: 480px) { .login-card { padding: 28px 22px; } }
	</style>
</head>
<body>
	<main class="login-card">
		<h1>Sign In</h1>
		<p class="intro">Enter your username and password to continue. (Demo: admin / 123456)</p>

		<form method="post">
			<div class="field">
				<label for="username">Username</label>
				<input type="text" id="username" name="username" value="<?= displayValue($username) ?>" autocomplete="username" <?= $isLocked ? 'disabled' : '' ?> required>
			</div>

			<div class="field">
				<label for="password">Password</label>
				<input type="password" id="password" name="password" autocomplete="current-password" <?= $isLocked ? 'disabled' : '' ?> required>
			</div>

			<button type="submit" <?= $isLocked ? 'disabled' : '' ?>>Log In</button>
		</form>

		<?php if ($message !== ''): ?>
			<div class="message <?= $messageType === 'error' ? 'error' : '' ?>" role="alert">
				<?= displayValue($message) ?>
			</div>
		<?php endif; ?>

		<div class="attempts">
			<span>Failed attempts: <strong><?= (int) $_SESSION['attempts'] ?> / <?= $maxAttempts ?></strong></span>
			<a class="reset-link" href="login.php?reset=1">Reset Attempts</a>
		</div>
	</main>
</body>
</html>
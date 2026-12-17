<?php
session_start();

const VALID_USERNAME = 'admin';
const VALID_PASSWORD = '123456';

if (!isset($_SESSION['failed_login_attempts'])) {
	$_SESSION['failed_login_attempts'] = 0;
}

$username = '';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username'] ?? '');
	$password = $_POST['password'] ?? '';

	if ($username === VALID_USERNAME && $password === VALID_PASSWORD) {
		$message = 'Login successful. Welcome, ' . $username . '!';
		$messageType = 'success';
	} else {
		$_SESSION['failed_login_attempts']++;
		$message = 'Login failed. Please check your username and password.';
		$messageType = 'error';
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
		.message, .attempts { margin: 20px 0 0; padding: 14px 16px; border-radius: 8px; }
		.message { color: #145c4a; background: #e4f5ed; }
		.message.error { color: #8c2f25; background: #fcebea; }
		.attempts { margin-bottom: 0; color: #657789; background: #f1f5f6; }
		.message p, .attempts { margin: 0; }
		@media (max-width: 480px) { .login-card { padding: 28px 22px; } }
	</style>
</head>
<body>
	<main class="login-card">
		<h1>Sign In</h1>
		<p class="intro">Enter your username and password to continue.</p>

		<form method="post">
			<div class="field">
				<label for="username">Username</label>
				<input type="text" id="username" name="username" value="<?= displayValue($username) ?>" autocomplete="username" required>
			</div>

			<div class="field">
				<label for="password">Password</label>
				<input type="password" id="password" name="password" autocomplete="current-password" required>
			</div>

			<button type="submit">Log In</button>
		</form>

		<?php if ($message !== ''): ?>
			<div class="message <?= $messageType === 'error' ? 'error' : '' ?>" role="alert">
				<?= displayValue($message) ?>
			</div>
		<?php endif; ?>

		<p class="attempts">Failed login attempts: <?= (int) $_SESSION['failed_login_attempts'] ?></p>
	</main>
</body>
</html>

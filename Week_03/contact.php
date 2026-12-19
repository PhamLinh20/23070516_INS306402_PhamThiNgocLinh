<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Assignment: INS3064 - Week 03 - Exercise A (Contact Form)
 */

$errors = [];
$success = false;

$name = '';
$email = '';
$phone = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$name = trim($_POST['name'] ?? '');
	$email = trim($_POST['email'] ?? '');
	$phone = trim($_POST['phone'] ?? '');
	$message = trim($_POST['message'] ?? '');

	if ($name === '') {
		$errors['name'] = 'Please enter your full name.';
	} elseif (strlen($name) < 2) {
		$errors['name'] = 'Full name must be at least 2 characters.';
	}

	if ($email === '') {
		$errors['email'] = 'Please enter your email address.';
	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$errors['email'] = 'Please enter a valid email address.';
	}

	if ($phone === '') {
		$errors['phone'] = 'Please enter your phone number.';
	} elseif (!preg_match('/^\d{10,11}$/', $phone)) {
		$errors['phone'] = 'Phone number must be 10 to 11 digits.';
	}

	if ($message === '') {
		$errors['message'] = 'Please enter a message.';
	} elseif (strlen($message) < 10) {
		$errors['message'] = 'Message must be at least 10 characters.';
	}

	if (empty($errors)) {
		$success = true;
	}
}

function oldValue(string $value): string
{
	return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contact Form</title>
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
		.container {
			width: min(100%, 540px);
			padding: 36px;
			border-radius: 16px;
			background: #fff;
			box-shadow: 0 20px 50px rgba(36, 52, 71, 0.16);
		}
		h1 { margin: 0 0 8px; font-family: Georgia, serif; }
		.intro { margin: 0 0 26px; color: #657789; line-height: 1.5; }
		.form-group { margin-bottom: 18px; }
		label { display: block; margin-bottom: 7px; font-weight: bold; }
		input, textarea {
			width: 100%;
			padding: 12px 14px;
			border: 1px solid #d4dfe5;
			border-radius: 8px;
			color: #243447;
			background: #fcfdfd;
			font: inherit;
			font-size: 1rem;
		}
		textarea { min-height: 130px; resize: vertical; }
		input:focus, textarea:focus { outline: 3px solid rgba(40, 138, 126, 0.2); border-color: #288a7e; }
		.error-field { border-color: #c0392b; }
		.error-message { margin: 6px 0 0; color: #b33226; font-size: 0.9rem; }
		.success-message, .error-summary { margin-bottom: 20px; padding: 14px 16px; border-radius: 8px; }
		.success-message { color: #145c4a; background: #e4f5ed; }
		.error-summary { color: #8c2f25; background: #fcebea; }
		button {
			width: 100%;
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
		@media (max-width: 480px) { .container { padding: 28px 22px; } }
	</style>
</head>
<body>
	<main class="container">
		<h1>Contact Us</h1>
		<p class="intro">Send us a message and we will get back to you soon.</p>

		<?php if ($success): ?>
			<div class="success-message" role="status">
				<p><strong>Thank you, <?= oldValue($name) ?>!</strong> Your message has been sent successfully.</p>
				<p><strong>Email:</strong> <?= oldValue($email) ?></p>
				<p><strong>Phone:</strong> <?= oldValue($phone) ?></p>
				<p><strong>Message:</strong> <?= nl2br(oldValue($message)) ?></p>
			</div>
		<?php elseif (!empty($errors)): ?>
			<div class="error-summary" role="alert">Please correct the errors below.</div>
		<?php endif; ?>

		<?php if (!$success): ?>
			<form method="post" novalidate>
				<div class="form-group">
					<label for="name">Full name *</label>
					<input type="text" id="name" name="name" value="<?= oldValue($name) ?>" class="<?= isset($errors['name']) ? 'error-field' : '' ?>" required>
					<?php if (isset($errors['name'])): ?><p class="error-message"><?= oldValue($errors['name']) ?></p><?php endif; ?>
				</div>

				<div class="form-group">
					<label for="email">Email *</label>
					<input type="email" id="email" name="email" value="<?= oldValue($email) ?>" class="<?= isset($errors['email']) ? 'error-field' : '' ?>" required>
					<?php if (isset($errors['email'])): ?><p class="error-message"><?= oldValue($errors['email']) ?></p><?php endif; ?>
				</div>

				<div class="form-group">
					<label for="phone">Phone number (10–11 digits) *</label>
					<input type="tel" id="phone" name="phone" value="<?= oldValue($phone) ?>" class="<?= isset($errors['phone']) ? 'error-field' : '' ?>" required>
					<?php if (isset($errors['phone'])): ?><p class="error-message"><?= oldValue($errors['phone']) ?></p><?php endif; ?>
				</div>

				<div class="form-group">
					<label for="message">Message *</label>
					<textarea id="message" name="message" class="<?= isset($errors['message']) ? 'error-field' : '' ?>" required><?= oldValue($message) ?></textarea>
					<?php if (isset($errors['message'])): ?><p class="error-message"><?= oldValue($errors['message']) ?></p><?php endif; ?>
				</div>

				<button type="submit">Send Message</button>
			</form>
		<?php endif; ?>
	</main>
</body>
</html>
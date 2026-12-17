<?php
$num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_FLOAT);
$num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_FLOAT);
$hasInput = $_SERVER['REQUEST_METHOD'] === 'POST';
$isValid = $hasInput && $num1 !== false && $num1 !== null && $num2 !== false && $num2 !== null;
$error = '';

if ($isValid && $num2 == 0) {
	$error = 'The second number cannot be zero when dividing.';
} elseif ($isValid) {
	$calculations = [
		['symbol' => '+', 'label' => 'Addition', 'result' => $num1 + $num2],
		['symbol' => '-', 'label' => 'Subtraction', 'result' => $num1 - $num2],
		['symbol' => 'x', 'label' => 'Multiplication', 'result' => $num1 * $num2],
		['symbol' => '/', 'label' => 'Division', 'result' => $num1 / $num2],
	];
} elseif ($hasInput) {
	$error = 'Please enter two valid numbers.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Number Lab | Calculator</title>
	<style>
		:root {
			--ink: #172033;
			--muted: #667085;
			--paper: #f7f9fc;
			--line: #e4e9f2;
			--accent: #e6633f;
			--accent-dark: #b83e23;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			min-height: 100vh;
			padding: 32px 20px;
			color: var(--ink);
			font-family: Georgia, 'Times New Roman', serif;
			background: #dce6ee;
			background-image: radial-gradient(#ffffff99 1px, transparent 1px), linear-gradient(135deg, #dce6ee, #f6e8dd);
			background-size: 18px 18px, 100% 100%;
		}

		main {
			width: min(900px, 100%);
			margin: 0 auto;
			overflow: hidden;
			background: var(--paper);
			border: 1px solid #ffffff;
			box-shadow: 0 24px 60px #43556b33;
		}

		header {
			padding: 42px clamp(24px, 6vw, 64px) 36px;
			background: var(--ink);
			color: white;
			position: relative;
		}

		header::after {
			content: '';
			position: absolute;
			right: 9%;
			bottom: -28px;
			width: 110px;
			height: 56px;
			border: 2px solid var(--accent);
			border-top: 0;
			transform: rotate(-8deg);
		}

		.eyebrow {
			margin: 0 0 12px;
			color: #ff987b;
			font: 700 12px/1.2 Arial, sans-serif;
			letter-spacing: 0.16em;
			text-transform: uppercase;
		}

		h1 { margin: 0; font-size: clamp(38px, 7vw, 64px); line-height: 0.95; font-weight: 400; }
		.intro { max-width: 480px; margin: 20px 0 0; color: #c6cfdd; font: 16px/1.6 Arial, sans-serif; }

		.content { padding: 46px clamp(24px, 6vw, 64px) 56px; }
		.input-form { display: flex; align-items: end; gap: 16px; margin-bottom: 38px; }
		.input-group { flex: 1; }
		.input-group label { display: block; margin-bottom: 8px; color: var(--muted); font: 700 12px Arial, sans-serif; letter-spacing: 0.08em; text-transform: uppercase; }
		.input-group input { width: 100%; padding: 14px 16px; border: 1px solid var(--line); color: var(--ink); background: white; font: 700 22px Georgia, serif; }
		.input-group input:focus { outline: 2px solid var(--accent); outline-offset: 2px; }
		.calculate-button { padding: 15px 22px; border: 0; background: var(--accent); color: white; cursor: pointer; font: 700 14px Arial, sans-serif; }
		.calculate-button:hover { background: var(--accent-dark); }
		.error { margin: -18px 0 30px; color: var(--accent-dark); font: 14px Arial, sans-serif; }

		.numbers {
			display: flex;
			align-items: center;
			gap: 12px;
			margin-bottom: 38px;
			font: 700 14px Arial, sans-serif;
			color: var(--muted);
		}

		.number {
			padding: 12px 16px;
			border: 1px solid var(--line);
			background: white;
			color: var(--ink);
			font: 700 22px Georgia, serif;
		}

		.operator { color: var(--accent); font-size: 24px; }

		.results {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 16px;
		}

		.result {
			min-height: 150px;
			padding: 22px;
			border: 1px solid var(--line);
			border-left: 4px solid var(--accent);
			background: white;
		}

		.result-label { margin: 0 0 22px; color: var(--muted); font: 700 12px Arial, sans-serif; letter-spacing: 0.08em; text-transform: uppercase; }
		.equation { margin: 0; color: var(--muted); font: 16px Arial, sans-serif; }
		.answer { display: block; margin-top: 8px; color: var(--ink); font-size: 34px; }

		@media (max-width: 560px) {
			body { padding: 0; }
			.results { grid-template-columns: 1fr; }
			.numbers { flex-wrap: wrap; }
			.input-form { align-items: stretch; flex-direction: column; }
		}
	</style>
</head>
<body>
	<main>
		<header>
			<p class="eyebrow">Session 01 / PHP basics</p>
			<h1>Number lab</h1>
			<p class="intro">A small collection of everyday calculations, generated directly from two numbers.</p>
		</header>

		<section class="content" aria-labelledby="results-title">
			<form class="input-form" method="post">
				<div class="input-group">
					<label for="num1">First number</label>
					<input id="num1" name="num1" type="number" step="any" required value="<?php echo $num1 !== false && $num1 !== null ? htmlspecialchars((string) $num1) : ''; ?>">
				</div>
				<div class="input-group">
					<label for="num2">Second number</label>
					<input id="num2" name="num2" type="number" step="any" required value="<?php echo $num2 !== false && $num2 !== null ? htmlspecialchars((string) $num2) : ''; ?>">
				</div>
				<button class="calculate-button" type="submit">Calculate</button>
			</form>

			<?php if ($error): ?>
				<p class="error" role="alert"><?php echo $error; ?></p>
			<?php endif; ?>

			<h2 id="results-title" hidden>Calculation results</h2>
			<?php if ($isValid && !$error): ?>
				<div class="numbers" aria-label="Numbers used in the calculations">
					<span>Using</span>
					<span class="number"><?php echo $num1; ?></span>
					<span class="operator">and</span>
					<span class="number"><?php echo $num2; ?></span>
				</div>

				<div class="results">
					<?php foreach ($calculations as $calculation): ?>
						<article class="result">
							<p class="result-label"><?php echo $calculation['label']; ?></p>
							<p class="equation">
								<?php echo $num1 . ' ' . $calculation['symbol'] . ' ' . $num2 . ' ='; ?>
								<strong class="answer"><?php echo number_format($calculation['result'], 2); ?></strong>
							</p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
	</main>
</body>
</html>

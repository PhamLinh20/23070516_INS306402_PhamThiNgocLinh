<?php
$greeting = 'Hello, World!';
$subtitle = 'Welcome to your first PHP page.';
$today = date('l, F j, Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Hello World | PHP</title>
	<style>
		:root {
			--navy: #071b3a;
			--blue: #1769d1;
			--sky: #d9efff;
			--ice: #f5fbff;
			--muted: #536b87;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			min-height: 100vh;
			padding: 24px;
			color: var(--navy);
			font-family: Georgia, 'Times New Roman', serif;
			background-color: var(--sky);
			background-image: radial-gradient(#ffffff99 1px, transparent 1px), linear-gradient(135deg, #b9e3ff 0%, #e6f5ff 48%, #b9d4ff 100%);
			background-size: 18px 18px, 200% 200%;
			animation: sky-shift 18s ease-in-out infinite alternate;
		}

		.page {
			position: relative;
			display: flex;
			min-height: calc(100vh - 48px);
			width: min(1100px, 100%);
			margin: auto;
			overflow: hidden;
			background: var(--ice);
			box-shadow: 0 24px 70px #173d6833;
			animation: page-enter 800ms ease-out both;
		}

		.page::before,
		.page::after {
			content: '';
			position: absolute;
			border-radius: 50%;
			pointer-events: none;
		}

		.page::before {
			width: 280px;
			height: 280px;
			right: -90px;
			top: -100px;
			background: #1769d11c;
			animation: float 8s ease-in-out infinite;
		}

		.page::after {
			width: 180px;
			height: 180px;
			left: -80px;
			bottom: -70px;
			border: 22px solid #1769d11c;
			animation: float 10s ease-in-out infinite reverse;
		}

		.panel {
			position: relative;
			z-index: 1;
			display: flex;
			flex: 1;
			flex-direction: column;
			justify-content: space-between;
			padding: clamp(28px, 6vw, 72px);
		}

		.brand {
			display: flex;
			align-items: center;
			gap: 12px;
			color: var(--blue);
			font: 700 13px Arial, sans-serif;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			animation: reveal 700ms 150ms ease-out both;
		}

		.brand-mark {
			display: grid;
			width: 34px;
			height: 34px;
			place-items: center;
			color: white;
			background: var(--blue);
			border-radius: 50%;
			font: 700 16px Georgia, serif;
			box-shadow: 0 8px 18px #1769d14d;
			animation: pulse 3s ease-in-out infinite;
		}

		.content {
			max-width: 680px;
			margin: auto 0;
			padding: 72px 0;
			animation: reveal 800ms 300ms ease-out both;
		}

		.eyebrow {
			margin: 0 0 20px;
			color: var(--blue);
			font: 700 14px Arial, sans-serif;
			letter-spacing: 0.1em;
			text-transform: uppercase;
		}

		h1 {
			margin: 0;
			color: var(--navy);
			font-size: clamp(52px, 9vw, 108px);
			font-weight: 400;
			letter-spacing: 0;
			line-height: 0.9;
			text-shadow: 5px 7px 0 #1769d114;
		}

		.subtitle {
			max-width: 440px;
			margin: 28px 0 0;
			color: var(--muted);
			font: 20px/1.55 Arial, sans-serif;
		}

		.details {
			display: flex;
			align-items: center;
			gap: 20px;
			margin-top: 42px;
			color: var(--muted);
			font: 13px Arial, sans-serif;
		}

		.rule { width: 48px; height: 2px; background: var(--blue); }

		footer {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
			color: #6d86a3;
			font: 12px Arial, sans-serif;
		}

		@keyframes sky-shift {
			from { background-position: 0 0, 0% 0%; }
			to { background-position: 0 0, 100% 100%; }
		}

		@keyframes page-enter {
			from { opacity: 0; transform: translateY(18px) scale(0.98); }
			to { opacity: 1; transform: translateY(0) scale(1); }
		}

		@keyframes reveal {
			from { opacity: 0; transform: translateY(16px); }
			to { opacity: 1; transform: translateY(0); }
		}

		@keyframes float {
			0%, 100% { transform: translate(0, 0); }
			50% { transform: translate(14px, 10px); }
		}

		@keyframes pulse {
			0%, 100% { transform: scale(1); }
			50% { transform: scale(1.08); }
		}

		@media (prefers-reduced-motion: reduce) {
			*, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; }
		}

		.php-tag {
			padding: 7px 10px;
			color: var(--blue);
			border: 1px solid #276fbf44;
			font-weight: 700;
		}

		@media (max-width: 600px) {
			body { padding: 0; }
			.page { min-height: 100vh; }
			.panel { padding: 28px; }
			.content { padding: 100px 0; }
			.details { align-items: flex-start; flex-direction: column; gap: 12px; }
			.rule { width: 36px; }
			footer { align-items: flex-start; flex-direction: column; }
		}
	</style>
</head>
<body>
	<main class="page">
		<div class="panel">
			<div class="brand">
				<span class="brand-mark">P</span>
				<span>PHP Basics</span>
			</div>

			<section class="content">
				<p class="eyebrow">A small beginning</p>
				<h1><?php echo $greeting; ?></h1>
				<p class="subtitle"><?php echo $subtitle; ?> Every great project starts with one line of code.</p>
				<div class="details">
					<span class="rule"></span>
					<span><?php echo $today; ?></span>
				</div>
			</section>

			<footer>
				<span>Session 01</span>
				<span class="php-tag">&lt;?php echo 'hello'; ?&gt;</span>
			</footer>
		</div>
	</main>
</body>
</html>

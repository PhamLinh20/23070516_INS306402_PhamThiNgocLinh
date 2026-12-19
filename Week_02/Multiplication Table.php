<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Date: 2026-12-20
 * Assignment: INS3064 - Week 02 - Exercise B (Multiplication Table)
 */

$startNumber = 2;   // First table to print
$endNumber   = 9;   // Last table to print
$maxTimes    = 10;  // Each table runs from 1 x n ... 10 x n
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Multiplication Table | Session 02</title>
	<style>
		:root {
			--ink: #172033;
			--muted: #667085;
			--paper: #f7f9fc;
			--line: #e4e9f2;
			--accent: #e6633f;
			--accent-dark: #b83e23;
			--soft: #fff1ea;
		}

		* { box-sizing: border-box; }

		body {
			margin: 0;
			padding: 32px 20px 56px;
			color: var(--ink);
			font-family: Georgia, 'Times New Roman', serif;
			background-color: #dce6ee;
			background-image: radial-gradient(#ffffff99 1px, transparent 1px), linear-gradient(135deg, #dce6ee, #f6e8dd);
			background-size: 18px 18px, 100% 100%;
		}

		main {
			width: min(1120px, 100%);
			margin: 0 auto;
			background: var(--paper);
			border: 1px solid #ffffff;
			box-shadow: 0 24px 60px #43556b33;
		}

		header {
			padding: 42px clamp(24px, 6vw, 64px) 36px;
			background: var(--ink);
			color: white;
		}

		.eyebrow {
			margin: 0 0 12px;
			color: #ff987b;
			font: 700 12px/1.2 Arial, sans-serif;
			letter-spacing: 0.16em;
			text-transform: uppercase;
		}

		h1 { margin: 0; font-size: clamp(34px, 6vw, 58px); font-weight: 400; line-height: 1; }
		.intro { max-width: 640px; margin: 18px 0 0; color: #c6cfdd; font: 15px/1.6 Arial, sans-serif; }

		.content { padding: 42px clamp(24px, 6vw, 64px) 56px; }

		h2 { margin: 0 0 6px; font-size: 26px; font-weight: 400; }

		.hint {
			margin: 0 0 26px;
			color: var(--muted);
			font: 14px/1.6 Arial, sans-serif;
		}

		/* ---------- Grid of one table per number (outer loop) ---------- */
		.tables {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(268px, 1fr));
			gap: 22px;
			margin-bottom: 56px;
		}

		.card {
			border: 1px solid var(--line);
			background: white;
			box-shadow: 0 10px 24px #43556b14;
			transition: transform 160ms ease, box-shadow 160ms ease;
		}

		.card:hover { transform: translateY(-4px); box-shadow: 0 18px 34px #43556b26; }

		.card-head {
			display: flex;
			align-items: center;
			gap: 12px;
			padding: 16px 18px;
			background: var(--ink);
		}

		.badge {
			display: grid;
			place-items: center;
			width: 38px;
			height: 38px;
			color: white;
			background: var(--accent);
			font: 700 20px Georgia, serif;
		}

		.card-head h3 { margin: 0; color: white; font-size: 17px; font-weight: 400; letter-spacing: 0.02em; }

		table { width: 100%; border-collapse: collapse; font: 14px Arial, sans-serif; }

		.card th {
			padding: 10px 18px;
			color: var(--muted);
			background: var(--soft);
			font: 700 11px Arial, sans-serif;
			letter-spacing: 0.1em;
			text-transform: uppercase;
			text-align: left;
		}

		.card th:last-child,
		.card td:last-child { text-align: right; }

		.card td { padding: 9px 18px; border-top: 1px solid var(--line); color: var(--ink); }
		.card tbody tr:nth-child(even) td { background: #f8fafc; }
		.card tbody tr:hover td { background: #fff4ed; }

		.product { color: var(--accent-dark); font: 700 16px Georgia, serif; }

		/* ---------- Combined summary table ---------- */
		.summary { border: 1px solid var(--line); background: white; overflow-x: auto; }
		.summary table { min-width: 520px; }

		.summary th,
		.summary td {
			padding: 12px 10px;
			border: 1px solid var(--line);
			font: 700 14px Arial, sans-serif;
			text-align: center;
		}

		.summary thead th,
		.summary tbody th { color: white; background: var(--ink); }
		.summary thead th:first-child { color: #ff987b; }
		.summary td { color: var(--muted); }
		.summary tbody tr:nth-child(even) td { background: #f8fafc; }
		.summary td:hover { color: var(--accent-dark); background: var(--soft); }
		.summary .square { color: var(--accent-dark); background: var(--soft); }
	</style>
</head>
<body>
	<main>
		<header>
			<p class="eyebrow">Session 02 / Exercise B</p>
			<h1>Multiplication table</h1>
			<p class="intro">
				Tables <?= $startNumber ?> through <?= $endNumber ?> printed with nested loops:
				the outer loop picks the number, the inner loop walks through the multipliers.
			</p>
		</header>

		<section class="content">
			<h2>Separate tables</h2>
			<p class="hint">One HTML table per number &mdash; <code>for ($number = <?= $startNumber ?>; $number &lt;= <?= $endNumber ?>; $number++)</code> around <code>for ($times = 1; $times &lt;= <?= $maxTimes ?>; $times++)</code>.</p>

			<div class="tables">
				<?php for ($number = $startNumber; $number <= $endNumber; $number++): ?>
					<article class="card">
						<div class="card-head">
							<span class="badge"><?= $number ?></span>
							<h3>Multiplication table of <?= $number ?></h3>
						</div>
						<table>
							<thead>
								<tr>
									<th scope="col">Calculation</th>
									<th scope="col">Result</th>
								</tr>
							</thead>
							<tbody>
								<?php for ($times = 1; $times <= $maxTimes; $times++): ?>
									<tr>
										<td><?= $number ?> &times; <?= $times ?> =</td>
										<td class="product"><?= $number * $times ?></td>
									</tr>
								<?php endfor; ?>
							</tbody>
						</table>
					</article>
				<?php endfor; ?>
			</div>

			<h2>All in one table</h2>
			<p class="hint">The same two loops, but the outer loop builds the rows and the inner loop builds the cells. The diagonal highlights the squares.</p>

			<div class="summary">
				<table>
					<thead>
						<tr>
							<th scope="col">&times;</th>
							<?php for ($column = $startNumber; $column <= $endNumber; $column++): ?>
								<th scope="col"><?= $column ?></th>
							<?php endfor; ?>
						</tr>
					</thead>
					<tbody>
						<?php for ($row = $startNumber; $row <= $endNumber; $row++): ?>
							<tr>
								<th scope="row"><?= $row ?></th>
								<?php for ($column = $startNumber; $column <= $endNumber; $column++): ?>
									<td<?= $row === $column ? ' class="square"' : '' ?>><?= $row * $column ?></td>
								<?php endfor; ?>
							</tr>
						<?php endfor; ?>
					</tbody>
				</table>
			</div>
		</section>
	</main>
</body>
</html>
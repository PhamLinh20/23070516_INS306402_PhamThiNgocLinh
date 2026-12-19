<?php
// Check whether a given number is prime
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }

    for ($i = 2; $i <= sqrt($n); $i++) {
        if ($n % $i === 0) {
            return false;
        }
    }

    return true;
}

// Collect all prime numbers from 1 to 100
$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

$totalPrimes = count($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1–100)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            text-align: center;
        }
        h1 {
            margin-top: 0;
            color: #1d4ed8;
        }
        .summary {
            margin-bottom: 24px;
            font-size: 16px;
            color: #475569;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }
        .cell {
            padding: 14px 8px;
            border-radius: 8px;
            background-color: #e2e8f0;
            font-weight: bold;
            font-size: 18px;
        }
        /* Highlight twin primes (difference of 2) in red */
        .twin {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #f87171;
        }
        .legend {
            margin-top: 20px;
            font-size: 13px;
            color: #64748b;
        }
        .legend span {
            display: inline-block;
            width: 12px;
            height: 12px;
            background: #fee2e2;
            border: 1px solid #f87171;
            vertical-align: middle;
            margin-right: 6px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Prime Numbers (1–100)</h1>
        <p class="summary">Total prime numbers found: <strong><?= $totalPrimes ?></strong></p>

        <div class="grid">
            <?php foreach ($primes as $prime): ?>
                <?php
                $isTwin = in_array($prime - 2, $primes, true) || in_array($prime + 2, $primes, true);
                ?>
                <div class="cell <?= $isTwin ? 'twin' : '' ?>">
                    <?= $prime ?>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="legend"><span></span>Highlighted in red: twin primes (differ by 2)</p>
    </div>
</body>
</html>
<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 02 - Student Grade Calculator
 * ============================================================================
 */

// ----------------------------------------------------------------------------
// 1. STUDENT DATA (Associative arrays with indexed score arrays)
// Includes required edge cases: perfect 100s, all 0s, identical scores, boundary 90.0
// ----------------------------------------------------------------------------
$students = [
    ['name' => 'Pham Thi Ngoc Linh', 'scores' => [90, 90, 90, 90]],       // Edge case: identical & exact 90 boundary (A)
    ['name' => 'Alice Nguyen',       'scores' => [100, 100, 100, 100]],   // Edge case: perfect 100 on all tests (A)
    ['name' => 'Bob Tran',           'scores' => [85, 92, 78, 81]],       // Normal case: B
    ['name' => 'Charlie Le',         'scores' => [70, 65, 80, 72]],       // Normal case: C
    ['name' => 'Diana Pham',         'scores' => [60, 68, 58, 62]],       // Normal case: D
    ['name' => 'Evan Hoang',         'scores' => [0, 0, 0, 0]],           // Edge case: all 0s (F)
    ['name' => 'Fiona Vu',           'scores' => [0, 55, 42, 60]],        // Edge case: contains a single 0 (F)
];

// ----------------------------------------------------------------------------
// 2. CUSTOM FUNCTIONS
// ----------------------------------------------------------------------------

/**
 * Calculates the average score rounded to 1 decimal place using a for loop.
 */
function calculateAverage(array $scores): float {
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $sum = 0;
    for ($i = 0; $i < $count; $i++) {
        $sum += $scores[$i];
    }

    return round($sum / $count, 1);
}

/**
 * Assigns a letter grade based on the numeric average using if/elseif/else.
 */
function assignGrade(float $average): string {
    if ($average >= 90) {
        return 'A';
    } elseif ($average >= 80) {
        return 'B';
    } elseif ($average >= 70) {
        return 'C';
    } elseif ($average >= 60) {
        return 'D';
    } else {
        return 'F';
    }
}

/**
 * Maps a letter grade to its corresponding CSS color class.
 */
function getGradeClass(string $grade): string {
    return match ($grade) {
        'A' => 'grade-a',
        'B' => 'grade-b',
        'C' => 'grade-c',
        'D' => 'grade-d',
        default => 'grade-f',
    };
}

// ----------------------------------------------------------------------------
// 3. PROCESS DATA & SORT RESULTS
// ----------------------------------------------------------------------------
$results = [];

foreach ($students as $student) {
    $scores  = $student['scores'];
    $average = calculateAverage($scores);
    $highest = !empty($scores) ? max($scores) : 0;
    $lowest  = !empty($scores) ? min($scores) : 0;
    $grade   = assignGrade($average);

    $results[] = [
        'name'    => $student['name'],
        'scores'  => $scores,
        'average' => $average,
        'highest' => $highest,
        'lowest'  => $lowest,
        'grade'   => $grade,
    ];
}

// Sort results by average score in descending order (highest first)
usort($results, function (array $a, array $b): int {
    return $b['average'] <=> $a['average'];
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator — INS3064</title>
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
            padding: 2rem 1rem;
            line-height: 1.5;
        }
        .container {
            max-width: 960px;
            margin: 0 auto;
        }
        .card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            padding: 1.75rem;
            border: 1px solid #e2e8f0;
        }
        header {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
        }
        header h1 {
            font-size: 1.6rem;
            color: #0f172a;
        }
        header p {
            font-size: 0.9rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        th, td {
            padding: 0.85rem 1rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 600;
            white-space: nowrap;
        }
        th.center, td.center {
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }
        tbody tr:hover {
            background-color: #eff6ff;
        }
        .rank-badge {
            display: inline-block;
            width: 28px;
            height: 28px;
            line-height: 28px;
            text-align: center;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #334155;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .rank-1 {
            background-color: #fef08a;
            color: #854d0e;
        }
        .scores-text {
            font-family: "Consolas", "Courier New", monospace;
            color: #475569;
            font-size: 0.9rem;
        }
        .grade-badge {
            display: inline-block;
            min-width: 34px;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            font-weight: 700;
            text-align: center;
            font-size: 0.9rem;
        }
        /* Color-coded letter grades */
        .grade-a {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .grade-b {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }
        .grade-c {
            background-color: #fef9c3;
            color: #854d0e;
            border: 1px solid #fde047;
        }
        .grade-d {
            background-color: #ffedd5;
            color: #9a3412;
            border: 1px solid #fdba74;
        }
        .grade-f {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .legend {
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: #64748b;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        footer {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.82rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <header>
            <h1>Student Grade Calculator</h1>
            <p>INS3064 — Homework 02 | Student: Pham Thi Ngoc Linh (23070516)</p>
        </header>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th class="center">Rank</th>
                        <th>Name</th>
                        <th>Scores</th>
                        <th class="center">Average</th>
                        <th class="center">Highest</th>
                        <th class="center">Lowest</th>
                        <th class="center">Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $index => $row): ?>
                        <?php
                            $rank = $index + 1;
                            $gradeClass = getGradeClass($row['grade']);
                        ?>
                        <tr>
                            <td class="center">
                                <span class="rank-badge <?= $rank === 1 ? 'rank-1' : '' ?>"><?= $rank ?></span>
                            </td>
                            <td><strong><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td class="scores-text"><?= implode(', ', $row['scores']) ?></td>
                            <td class="center"><strong><?= number_format($row['average'], 1) ?></strong></td>
                            <td class="center"><?= $row['highest'] ?></td>
                            <td class="center"><?= $row['lowest'] ?></td>
                            <td class="center">
                                <span class="grade-badge <?= $gradeClass ?>"><?= $row['grade'] ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="legend">
            <span><strong>Grade Scale:</strong></span>
            <span>A: 90–100</span>
            <span>B: 80–89</span>
            <span>C: 70–79</span>
            <span>D: 60–69</span>
            <span>F: Below 60</span>
        </div>
    </div>

    <footer>
        Total Students: <?= count($results) ?> | Sorted by Average Score (Descending)
    </footer>
</div>

</body>
</html>
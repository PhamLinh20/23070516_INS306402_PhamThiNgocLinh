<?php
/**
 * ============================================================================
 * Student Name:  Pham Thi Ngoc Linh
 * Student ID:    23070516
 * Assignment:    Homework 09 - Robust PHP Calculator with Error Handling
 * Date:          2026-11-09
 * Course:        INS3064
 * ============================================================================
 */

error_reporting(E_ALL);
ini_set('display_errors', '0');
session_start();

// ----------------------------------------------------------------------------
// 1. CUSTOM EXCEPTION CLASSES
// ----------------------------------------------------------------------------
class DivisionByZeroException extends Exception {}
class InvalidOperatorException extends Exception {}
class InvalidInputException extends Exception {}

// ----------------------------------------------------------------------------
// 2. LOGGING & SECURITY HELPERS
// ----------------------------------------------------------------------------
function logCalculatorError(string $exceptionType, string $message, string $rawInput): void {
    $logFile = __DIR__ . '/calculator_errors.log';
    $timestamp = date('Y-m-d H:i:s');
    $userIp = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    
    $cleanInput = str_replace(["\r", "\n"], ' ', $rawInput);
    $logEntry = sprintf(
        "[%s] %s: %s | Input: \"%s\" | IP: %s%s",
        $timestamp,
        $exceptionType,
        $message,
        $cleanInput,
        $userIp,
        PHP_EOL
    );
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

if (!isset($_SESSION['calc_history']) || !is_array($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$num1Raw = '';
$operator = '+';
$num2Raw = '';
$allowedOperators = ['+', '-', '*', '/', '%', '**'];

$statusType = '';
$statusTitle = '';
$statusMessage = '';
$formattedOutput = '';

// ----------------------------------------------------------------------------
// 3. REQUEST PROCESSING
// ----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'calculate';

    if ($action === 'clear_history') {
        $_SESSION['calc_history'] = [];
        $statusType = 'warning';
        $statusTitle = 'History Cleared';
        $statusMessage = 'All previous calculation records have been removed from your session.';
    } elseif ($action === 'calculate') {
        $num1Raw = trim((string)filter_input(INPUT_POST, 'num1', FILTER_UNSAFE_RAW));
        $operator = trim((string)filter_input(INPUT_POST, 'operator', FILTER_UNSAFE_RAW));
        $num2Raw = trim((string)filter_input(INPUT_POST, 'num2', FILTER_UNSAFE_RAW));
        
        $rawExpression = "{$num1Raw} {$operator} {$num2Raw}";

        try {
            if ($num1Raw === '' || $num2Raw === '') {
                throw new InvalidInputException('Both the first number and second number are required. Please enter valid numeric values.');
            }
            if (!is_numeric($num1Raw) || !is_numeric($num2Raw)) {
                throw new InvalidInputException('Non-numeric input detected. Please enter valid integers or decimal numbers (e.g., 12, -4.5).');
            }

            $a = (float)$num1Raw;
            $b = (float)$num2Raw;

            if (!in_array($operator, $allowedOperators, true)) {
                throw new InvalidOperatorException("Unsupported operator '{$operator}'. Please select one of the valid operators (+, -, *, /, %, **).");
            }

            if (($operator === '/' || $operator === '%') && $b == 0.0) {
                $opName = ($operator === '/') ? 'Division' : 'Modulo';
                throw new DivisionByZeroException("{$opName} by zero is mathematically undefined. Please enter a non-zero second number.");
            }

            $result = 0;
            switch ($operator) {
                case '+':
                    $result = $a + $b;
                    break;
                case '-':
                    $result = $a - $b;
                    break;
                case '*':
                    $result = $a * $b;
                    break;
                case '/':
                    $result = $a / $b;
                    break;
                case '%':
                    $result = fmod($a, $b);
                    break;
                case '**':
                    $result = $a ** $b;
                    break;
            }

            if (is_infinite($result) || is_nan($result)) {
                throw new OverflowException('The calculation result exceeds PHP\'s numeric limits (Overflow). Please use smaller numbers or exponents.');
            }

            if ($operator === '/') {
                $displayResult = number_format($result, 4, '.', '');
            } else {
                $displayResult = (string)(int)round($result);
            }

            $expressionText = "{$num1Raw} {$operator} {$num2Raw}";
            $formattedOutput = "{$expressionText} = {$displayResult}";

            $statusType = 'success';
            $statusTitle = 'Calculation Successful';
            $statusMessage = $formattedOutput;

            array_unshift($_SESSION['calc_history'], [
                'expression' => $expressionText,
                'result'     => $displayResult,
                'timestamp'  => date('Y-m-d H:i:s')
            ]);

        } catch (InvalidInputException $e) {
            logCalculatorError('InvalidInputException', $e->getMessage(), $rawExpression);
            $statusType = 'error';
            $statusTitle = 'Invalid Input Error';
            $statusMessage = $e->getMessage();
        } catch (InvalidOperatorException $e) {
            logCalculatorError('InvalidOperatorException', $e->getMessage(), $rawExpression);
            $statusType = 'error';
            $statusTitle = 'Invalid Operator Error';
            $statusMessage = $e->getMessage();
        } catch (DivisionByZeroException $e) {
            logCalculatorError('DivisionByZeroException', $e->getMessage(), $rawExpression);
            $statusType = 'error';
            $statusTitle = 'Division by Zero Error';
            $statusMessage = $e->getMessage();
        } catch (OverflowException $e) {
            logCalculatorError('OverflowException', $e->getMessage(), $rawExpression);
            $statusType = 'error';
            $statusTitle = 'Numeric Overflow Error';
            $statusMessage = $e->getMessage();
        } catch (Throwable $e) {
            logCalculatorError(get_class($e), $e->getMessage(), $rawExpression);
            $statusType = 'error';
            $statusTitle = 'Unexpected System Error';
            $statusMessage = 'An unexpected error occurred while processing your calculation. Please verify your inputs and try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robust PHP Calculator — INS3064</title>
    <style>
        :root {
            --bg-color: #f4f6f9;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #64748b;
            --secondary-hover: #475569;
            --success-bg: #ecfdf5;
            --success-border: #10b981;
            --success-text: #065f46;
            --error-bg: #fef2f2;
            --error-border: #ef4444;
            --error-text: #991b1b;
            --warning-bg: #fffbeb;
            --warning-border: #f59e0b;
            --warning-text: #92400e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            padding: 2rem 1rem;
            line-height: 1.5;
        }

        .container {
            max-width: 680px;
            margin: 0 auto;
        }

        .card {
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        header {
            margin-bottom: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 1rem;
        }

        header h1 {
            font-size: 1.5rem;
            color: #0f172a;
        }

        header p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 110px 1fr;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 540px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
            color: #334155;
        }

        input[type="text"],
        select {
            padding: 0.65rem 0.75rem;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 1rem;
            color: var(--text-main);
            background-color: #fff;
            transition: border-color 0.15s ease;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        select {
            text-align: center;
            font-weight: 600;
        }

        .button-group {
            display: flex;
            gap: 0.75rem;
        }

        button {
            padding: 0.65rem 1.25rem;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            flex: 2;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: #fff;
            flex: 1;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-hover);
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-top: 1.25rem;
            border-left: 5px solid;
        }

        .alert-title {
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }

        .alert-body {
            font-size: 0.95rem;
        }

        .alert-success {
            background-color: var(--success-bg);
            border-color: var(--success-border);
            color: var(--success-text);
        }

        .alert-success .alert-body {
            font-size: 1.2rem;
            font-weight: 700;
            font-family: "Consolas", "Courier New", monospace;
        }

        .alert-error {
            background-color: var(--error-bg);
            border-color: var(--error-border);
            color: var(--error-text);
        }

        .alert-warning {
            background-color: var(--warning-bg);
            border-color: var(--warning-border);
            color: var(--warning-text);
        }

        h2 {
            font-size: 1.15rem;
            margin-bottom: 1rem;
            color: #0f172a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
        }

        td.mono {
            font-family: "Consolas", "Courier New", monospace;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            color: var(--text-muted);
            padding: 1.5rem 0;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <header>
            <h1>Robust PHP Calculator</h1>
            <p>INS3064 — Session 09 | Student: Pham Thi Ngoc Linh (23070516)</p>
        </header>

        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="num1">First Number</label>
                    <input 
                        type="text" 
                        id="num1" 
                        name="num1" 
                        placeholder="e.g., 10" 
                        value="<?php echo htmlspecialchars($num1Raw, ENT_QUOTES, 'UTF-8'); ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="operator">Operator</label>
                    <select id="operator" name="operator">
                        <?php foreach ($allowedOperators as $op): ?>
                            <option value="<?php echo htmlspecialchars($op, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($operator === $op) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($op, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="num2">Second Number</label>
                    <input 
                        type="text" 
                        id="num2" 
                        name="num2" 
                        placeholder="e.g., 3" 
                        value="<?php echo htmlspecialchars($num2Raw, ENT_QUOTES, 'UTF-8'); ?>"
                    >
                </div>
            </div>

            <div class="button-group">
                <button type="submit" name="action" value="calculate" class="btn-primary">Calculate</button>
                <button type="submit" name="action" value="clear_history" class="btn-secondary">Clear History</button>
            </div>
        </form>

        <?php if ($statusType !== ''): ?>
            <div class="alert alert-<?php echo htmlspecialchars($statusType, ENT_QUOTES, 'UTF-8'); ?>" role="alert">
                <div class="alert-title"><?php echo htmlspecialchars($statusTitle, ENT_QUOTES, 'UTF-8'); ?></div>
                <div class="alert-body"><?php echo htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Session Calculation History</h2>
        <?php if (!empty($_SESSION['calc_history'])): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Expression</th>
                        <th>Result</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['calc_history'] as $index => $record): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td class="mono"><?php echo htmlspecialchars($record['expression'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="mono"><?php echo htmlspecialchars($record['result'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($record['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-state">No calculations recorded in this session yet.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
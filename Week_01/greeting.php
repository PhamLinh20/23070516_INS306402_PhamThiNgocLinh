<?php
/*
 * Student Name: Pham Thi Ngoc Linh
 * Student ID: 23070516
 * Date: 2026-12-20
 * Assignment: INS3064 - Week 01 - Exercise C (Time-based Greeting)
 */

// Set timezone to Vietnam (UTC+7) so date("G") matches local time
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Get the current hour in 24-hour format (0-23)
$hour = (int) date("G");

// Determine greeting message and background color based on the hour
if ($hour >= 5 && $hour <= 11) {
    $greeting = "Good Morning! ☀️";
    $bgColor = "#fef08a"; // Yellow for morning
    $textColor = "#1e293b";
} elseif ($hour >= 12 && $hour <= 17) {
    $greeting = "Good Afternoon! 🌤️";
    $bgColor = "#fed7aa"; // Orange for afternoon
    $textColor = "#1e293b";
} elseif ($hour >= 18 && $hour <= 21) {
    $greeting = "Good Evening! 🌅";
    $bgColor = "#d8b4fe"; // Purple for evening
    $textColor = "#1e293b";
} else {
    $greeting = "Good Night! 🌙";
    $bgColor = "#1e3a8a"; // Dark blue for night
    $textColor = "#f8fafc";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-based Greeting</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .box {
            padding: 36px 48px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.18);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        }
        h1 {
            margin: 0 0 12px;
            font-size: 36px;
        }
        p {
            margin: 0;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1><?php echo $greeting; ?></h1>
        <p>Current hour (24-hour format): <strong><?php echo $hour; ?>:00</strong></p>
    </div>
</body>
</html>
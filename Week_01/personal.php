<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$name = "Pham Thi Ngoc Linh";
$age = 21;
$hobbies = [ "Listening to music", "Traveling"];
$studentId = "23070516";
$class = "INS3064-02";
$email = "23070516@vnu.edu.vn";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }
        .avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
        }
        h1 { color: #333; margin-bottom: 5px; }
        .subtitle { color: #666; margin-bottom: 20px; }
        .info { text-align: left; }
        .info-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        .info-item:last-child { border-bottom: none; }
        .label { color: #888; }
        .value { color: #333; font-weight: 500; }
        .hobbies-section {
            margin-top: 20px;
            text-align: left;
        }
        .hobbies-section h2 {
            font-size: 16px;
            color: #333;
            margin-bottom: 10px;
        }
        .hobbies-list {
            list-style-type: disc;
            padding-left: 20px;
            color: #444;
        }
        .hobbies-list li {
            margin-bottom: 6px;
        }
        .datetime {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="avatar">👤</div>

        <h1><?php echo $name; ?></h1>
        <p class="subtitle">My Personal Info</p>

        <section class="info">
            <div class="info-item">
                <span class="label">Name:</span>
                <span class="value"><?php echo $name; ?></span>
            </div>
            <div class="info-item">
                <span class="label">Age:</span>
                <span class="value"><?php echo $age; ?></span>
            </div>
            <div class="info-item">
                <span class="label">Student ID:</span>
                <span class="value"><?php echo $studentId; ?></span>
            </div>
            <div class="info-item">
                <span class="label">Class:</span>
                <span class="value"><?php echo $class; ?></span>
            </div>
            <div class="info-item">
                <span class="label">Email:</span>
                <span class="value"><?php echo $email; ?></span>
            </div>
        </section>

        <section class="hobbies-section">
            <h2>Hobbies</h2>
            <ul class="hobbies-list">
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?php echo $hobby; ?></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <div class="datetime">
            <p>Current Date: <?php echo date("Y-m-d"); ?></p>
            <p>Current Time: <?php echo date("H:i:s"); ?></p>
        </div>
    </main>
</body>
</html>

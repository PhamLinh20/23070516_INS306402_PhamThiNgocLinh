<?php
// register.php
$errors = [];
$success = false;

// Keep entered values
$name = $email = $password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $agree = isset($_POST['agree']);
    
    // Validate
    if (empty($name)) {
        $errors['name'] = "Please enter full name";
    } elseif (strlen($name) < 2) {
        $errors['name'] = "Name must be at least 2 characters";
    }
    
    if (empty($email)) {
        $errors['email'] = "Please enter email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors['password'] = "Please enter password";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }
    
    if ($password !== $confirmPassword) {
        $errors['confirm_password'] = "Passwords do not match";
    }
    
    if (!$agree) {
        $errors['agree'] = "You must agree to terms";
    }
    
    // If no errors
    if (empty($errors)) {
        $success = true;
        // TODO: Save to database
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Account</title>
    <style>
        * { box-sizing: border-box; }
body {
    font-family: Arial, sans-serif;
    background: #f5f5f5;
    padding: 20px;
}
.container {
    max-width: 500px;
    margin: 0 auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
h1 { text-align: center; color: #333; }
.form-group { margin-bottom: 20px; }
label { display: block; margin-bottom: 5px; font-weight: bold; }
input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
}
input:focus { border-color: #4CAF50; outline: none; }
input.error { border-color: #f44336; }
.error-message { color: #f44336; font-size: 14px; margin-top: 5px; }
.success-message {
    background: #4CAF50;
    color: white;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}
button {
    width: 100%;
    padding: 15px;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}
button:hover { background: #45a049; }
.checkbox-group { display: flex; align-items: center; gap: 10px; }
</style> 
</head>
<body>
    <div class="container">
        <h1>📝 Register Account</h1>
        
        <?php if ($success): ?>
            <div class="success-message">
                🎉 Registration successful! Welcome <?= htmlspecialchars($name) ?>
            </div>
        <?php else: ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name" 
                       value="<?= htmlspecialchars($name) ?>"
                       class="<?= isset($errors['name']) ? 'error' : '' ?>">
                <?php if (isset($errors['name'])): ?>
                    <div class="error-message"><?= $errors['name'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" 
                       value="<?= htmlspecialchars($email) ?>"
                       class="<?= isset($errors['email']) ? 'error' : '' ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="error-message"><?= $errors['email'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password"
                       class="<?= isset($errors['password']) ? 'error' : '' ?>">
                <?php if (isset($errors['password'])): ?>
                    <div class="error-message"><?= $errors['password'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password"
                       class="<?= isset($errors['confirm_password']) ? 'error' : '' ?>">
                <?php if (isset($errors['confirm_password'])): ?>
                    <div class="error-message"><?= $errors['confirm_password'] ?></div>
                <?php endif; ?>
            </div>
            
            <div class="form-group checkbox-group">
                <input type="checkbox" name="agree" id="agree">
                <label for="agree" style="font-weight: normal;">
                    I agree to terms of service
                </label>
            </div>
            <?php if (isset($errors['agree'])): ?>
                <div class="error-message"><?= $errors['agree'] ?></div>
            <?php endif; ?>
            
            <button type="submit">Register</button>
        </form>
        
        <?php endif; ?>
    </div>
</body>
</html>
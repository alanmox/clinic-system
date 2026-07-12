<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Auth.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: ' . APP_URL . '/index.php'); exit;
}

$auth    = new Auth();
$errors  = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->register($_POST)) {
        $success = true;
    } else {
        $errors = $auth->getErrors();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Register</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <div class="auth-logo">🏥</div>
            <h1>Create Account</h1>
            <p>Register as a new patient</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                ✅ Registration successful! <a href="<?= APP_URL ?>/index.php">Click here to login</a>
            </div>
        <?php else: ?>

        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           placeholder="Choose a username" required>
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name"
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
                           placeholder="Your full name" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                           placeholder="Your email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="text" name="phone"
                           value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>"
                           placeholder="+255-7xx-xxxxxx" required>
                </div>
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address"
                       value="<?= htmlspecialchars($_POST['address'] ?? '') ?>"
                       placeholder="Your home address (optional)">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password"
                           placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password"
                           placeholder="Repeat password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Create Account</button>
        </form>
        <?php endif; ?>

        <div class="auth-footer">
            <p>Already have an account? <a href="<?= APP_URL ?>/index.php">Login here</a></p>
        </div>
    </div>
</div>
</body>
</html>
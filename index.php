<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Auth.php';

if (!empty($_SESSION['logged_in'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ' . APP_URL . '/pages/admin/dashboard.php'); exit;
    } else {
        header('Location: ' . APP_URL . '/pages/patient/dashboard.php'); exit;
    }
}

$auth   = new Auth();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: ' . APP_URL . '/pages/admin/dashboard.php'); exit;
        } else {
            header('Location: ' . APP_URL . '/pages/patient/dashboard.php'); exit;
        }
    }
    $errors = $auth->getErrors();
}

$errorMsg = '';
if (isset($_GET['error'])) {
    $errorMsg = match($_GET['error']) {
        'login_required'  => 'Please log in to continue.',
        'session_expired' => 'Your session expired. Please log in again.',
        default           => ''
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Login</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body class="auth-body">
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-logo">🏥</div>
            <h1><?= APP_NAME ?></h1>
            <p>Patient Appointment Management System</p>
        </div>

        <?php if ($errorMsg): ?>
            <div class="alert alert-warning"><?= htmlspecialchars($errorMsg) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                       placeholder="Enter your username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account?
                <a href="<?= APP_URL ?>/pages/register.php">Register here</a>
            </p>
        </div>
    </div>
</div>
</body>
</html>
<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Patient.php';
require_once __DIR__ . '/../../classes/Database.php';

Auth::requirePatient();

$db   = Database::getInstance()->getConnection();
// Kufetch user_id na patient_id kwa usahihi kwa ajili ya constructor ya Patient class
$stmt = $db->prepare(
    "SELECT u.id AS user_id, p.id AS patient_id, u.username, u.email, p.full_name, p.phone, p.address
     FROM users u JOIN patients p ON u.id = p.user_id WHERE u.id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$row = $stmt->fetch();

$patient = new Patient(
    $row['user_id'], $row['patient_id'], $row['username'], $row['email'],
    $row['full_name'], $row['phone'], $row['address']
);
$stats = $patient->getDashboardStats();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Patient Dashboard</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../partials/patient_nav.php'; ?>
<div class="main-content">
    <div class="page-header">
        <h2> Welcome, <?= htmlspecialchars($patient->getFullName()) ?>!</h2>
        <p>Manage your appointments and health records</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">📅</div>
            <div class="stat-info">
                <h3><?= $stats['total'] ?? 0 ?></h3>
                <p>Total Appointments</p>
            </div>
        </div>
        <div class="stat-card stat-yellow">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <h3><?= $stats['pending'] ?? 0 ?></h3>
                <p>Pending</p>
            </div>
        </div>
        <div class="stat-card stat-green">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?= $stats['approved'] ?? 0 ?></h3>
                <p>Approved</p>
            </div>
        </div>
        <div class="stat-card stat-red">
            <div class="stat-icon">❌</div>
            <div class="stat-info">
                <h3><?= $stats['cancelled'] ?? 0 ?></h3>
                <p>Cancelled</p>
            </div>
        </div>
    </div>

    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="action-buttons">
            <a href="<?= APP_URL ?>/pages/patient/book_appointment.php" class="btn btn-primary">
                📅 Book Appointment
            </a>
            <a href="<?= APP_URL ?>/pages/patient/appointments.php" class="btn btn-secondary">
                📋 My Appointments
            </a>
            <a href="<?= APP_URL ?>/pages/patient/profile.php" class="btn btn-secondary">
                👤 My Profile
            </a>
        </div>
    </div>

    <div class="card mt-20">
        <h3>📋 My Profile Summary</h3>
        <table class="info-table">
            <tr><th>Username</th><td><?= htmlspecialchars($patient->getUsername()) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($patient->getEmail()) ?></td></tr>
            <tr><th>Phone</th><td><?= htmlspecialchars($patient->getPhone()) ?></td></tr>
            <tr><th>Address</th><td><?= htmlspecialchars($patient->getAddress() ?: 'Not provided') ?></td></tr>
        </table>
    </div>
</div>
</body>
</html>
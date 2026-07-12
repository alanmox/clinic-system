<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Admin.php';

Auth::requireAdmin();

$admin = new Admin($_SESSION['user_id'], $_SESSION['username'], $_SESSION['email']);
$stats = $admin->getDashboardStats();
$recent = $admin->getAllAppointments();
$recent = array_slice($recent, 0, 5); // Chukua 5 tu za mwisho
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> - Admin Dashboard</title>
    <link class="styles" rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../partials/admin_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>Admin Dashboard</h2>
        <p>System Overview and Patient Request Management</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <h3><?= $stats['total_patients'] ?></h3>
                <p>Total Patients</p>
            </div>
        </div>
        <div class="stat-card stat-teal">
            <div class="stat-icon">🩺</div>
            <div class="stat-info">
                <h3><?= $stats['total_doctors'] ?></h3>
                <p>Total Doctors</p>
            </div>
        </div>
        <div class="stat-card stat-yellow">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <h3><?= $stats['pending'] ?></h3>
                <p>Pending Review</p>
            </div>
        </div>
        <div class="stat-card stat-green">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?= $stats['approved'] ?></h3>
                <p>Approved Today</p>
            </div>
        </div>
    </div>

    <div class="card mt-20">
        <div class="card-header">
            <h3> Recent Appointment Requests (Top 5)</h3>
            <a href="<?= APP_URL ?>/pages/admin/appointments.php" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient</th> 
                    <th>Doctor</th>
                    <th>Date & Time</th>
                    <th>Reason (Decrypted)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recent)): ?>
                    <tr><td colspan="5" class="text-center">No recent appointments found.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['patient_name']) ?></strong></td>
                            <td><?= htmlspecialchars($row['doctor_name']) ?> (<?= htmlspecialchars($row['specialization']) ?>)</td>
                            <td> <?= htmlspecialchars($row['date']) ?> <br> ⏰ <?= htmlspecialchars($row['time']) ?></td>
                            <td><small><?= htmlspecialchars($row['reason']) ?></small></td>
                            <td>
                                <span class="badge badge-<?= $row['status'] === 'approved' ? 'green' : ($row['status'] === 'pending' ? 'yellow' : 'red') ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
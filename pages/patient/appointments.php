<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Patient.php';
require_once __DIR__ . '/../../classes/Database.php';

Auth::requirePatient();

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare(
    "SELECT u.id AS user_id,
            p.id AS patient_id,
            u.username,
            u.email,
            p.full_name,
            p.phone,
            p.address
     FROM users u
     JOIN patients p ON u.id = p.user_id
     WHERE u.id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$row = $stmt->fetch();

$patient = new Patient(
    $row['user_id'],
    $row['patient_id'],
    $row['username'],
    $row['email'],
    $row['full_name'],
    $row['phone'],
    $row['address']
);

$myAppointments = $patient->getAppointments();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?>  My Appointments</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../partials/patient_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📋 My Appointment History</h2>
        <p>Track the status of your clinic appointment requests here.</p>
    </div>

    <div class="card">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Specialization</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Reason for Visit</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myAppointments)): ?>
                    <tr><td colspan="6" class="text-center">You haven't booked any appointments yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($myAppointments as $app): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($app['doctor_name']) ?></strong></td>
                            <td><span style="color: var(--secondary);"><?= htmlspecialchars($app['specialization']) ?></span></td>
                            <td>📅 <?= htmlspecialchars($app['date']) ?></td>
                            <td>⏰ <?= htmlspecialchars($app['time']) ?></td>
                            <td>
                                <div style="max-width: 250px; font-size: 0.9rem; color: var(--secondary);">
                                    <?= htmlspecialchars($app['reason']) ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-<?= htmlspecialchars($app['status']) ?>">
                                    <?= ucfirst(htmlspecialchars($app['status'])) ?>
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
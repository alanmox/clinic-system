<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Admin.php';

// Hakikisha kuwa mtumiaji ni Admin kabla ya kufungua ukurasa huu
Auth::requireAdmin();

$admin = new Admin($_SESSION['user_id'], $_SESSION['username'], $_SESSION['email']);

$success = '';
$error = '';

/*
    HANDLE APPROVE / CANCEL
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $appointmentId = (int)($_POST['appointment_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($appointmentId && in_array($action, ['approve', 'cancel'])) {

        $status = ($action === 'approve') ? 'approved' : 'cancelled';

        if ($admin->updateAppointmentStatus($appointmentId, $status)) {

            $_SESSION['success'] = "Appointment $status successfully!";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit;

        } else {
            $error = "Failed to update appointment status.";
        }
    }
}

/*
    GET ALL APPOINTMENTS
*/
$appointments = $admin->getAllAppointments();

/*
    SUCCESS MESSAGE
*/
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Appointments</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/admin_nav.php'; ?>

<div class="main-content">

    <div class="card">
        <h2>Manage Patient Appointments</h2>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient Name</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (!empty($appointments)): ?>
                <?php foreach ($appointments as $app): ?>
                    <tr>

                        <td>#<?= $app['id'] ?></td>

                        <td><?= htmlspecialchars($app['patient_name'] ?? 'N/A') ?></td>

                        <td><?= htmlspecialchars($app['doctor_name'] ?? 'N/A') ?></td>

                        <td>
                            <?= htmlspecialchars($app['date'] ?? $app['appointment_date'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($app['time'] ?? $app['appointment_time'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <span class="status-badge status-<?= strtolower($app['status']) ?>">
                                <?= ucfirst($app['status']) ?>
                            </span>
                        </td>

                        <td>

                            <?php if (strtolower($app['status']) === 'pending'): ?>

                                <!-- APPROVE -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="appointment_id" value="<?= $app['id'] ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn-approve">Approve</button>
                                </form>

                                <!-- CANCEL -->
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="appointment_id" value="<?= $app['id'] ?>">
                                    <input type="hidden" name="action" value="cancel">
                                    <button type="submit" class="btn-cancel">Cancel</button>
                                </form>

                            <?php else: ?>
                                <span class="no-action">No Actions</span>
                            <?php endif; ?>

                        </td>

                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">
                        No appointments found
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
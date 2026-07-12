<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Admin.php';

// Hakikisha kuwa mtumiaji ni Admin (Security Control)
Auth::requireAdmin();

$admin = new Admin($_SESSION['user_id'], $_SESSION['username'], $_SESSION['email']);

// DHANA YA CRUD: READ (Kusoma wagonjwa wote na kufanya decryption)
// Method ya getAllPatients() inafanya decryption ya jina, simu na anuani ya kila mgonjwa
$patients = $admin->getAllPatients();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Registered Patients</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../partials/admin_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>👥 Registered Patients</h2>
        <p>View patient accounts and decrypted profile summaries (Authorized Access Only).</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Patient Directory</h3>
            <span class="badge badge-approved"><?= count($patients) ?> Registered</span>
        </div>

        <table class="data-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Full Name (Decrypted)</th>
                    <th>Email Address</th>
                    <th>Phone Number (Decrypted)</th>
                    <th>Home Address (Decrypted)</th>
                    <th>Registration Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($patients)): ?>
                    <tr><td colspan="7" class="text-center">No patients registered in the system yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($patients as $pat): ?>
                        <tr>
                            <td>#<?= htmlspecialchars($pat['user_id']) ?></td>
                            <td><strong><?= htmlspecialchars($pat['username']) ?></strong></td>
                            <td><?= htmlspecialchars($pat['full_name']) ?></td>
                            <td><?= htmlspecialchars($pat['email']) ?></td>
                            <td><?= htmlspecialchars($pat['phone']) ?></td>
                            <td><?= htmlspecialchars($pat['address'] ?: 'Not Provided') ?></td>
                            <td><?= htmlspecialchars($pat['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

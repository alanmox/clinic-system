<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Database.php';
require_once __DIR__ . '/../../classes/Encryptor.php'; // Aliongezwa kwa ajili ya kufumbua data (Decryption)

Auth::requirePatient();

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare(
    "SELECT u.username, u.email, p.full_name, p.phone, p.address 
     FROM users u JOIN patients p ON u.id = p.user_id WHERE u.id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// DHANA YA DECRYPTION: Kufungua wasifu uliosimbwa kabla ya kuuonyesha
$decryptedName    = Encryptor::decrypt($user['full_name']);
$decryptedPhone   = Encryptor::decrypt($user['phone']);
$decryptedAddress = Encryptor::decrypt($user['address']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — My Profile</title>
    <link class="styles" rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../partials/patient_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>👤 My Account Profile</h2>
        <p>Your registered personal information in the hospital database.</p>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <table class="info-table" style="width: 100%; border-collapse: collapse; margin-top: 10px;">
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Full Name</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border); font-weight: 600;"><?= htmlspecialchars($decryptedName) ?></td>
            </tr>
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Username</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border);"><?= htmlspecialchars($user['username']) ?></td>
            </tr>
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Email Address</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border);"><?= htmlspecialchars($user['email']) ?></td>
            </tr>
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Phone Number</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border);"><?= htmlspecialchars($decryptedPhone) ?></td>
            </tr>
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Home Address</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border);"><?= htmlspecialchars($decryptedAddress ?: 'Not Provided') ?></td>
            </tr>
            <tr>
                <th style="padding: 15px; text-align: left; border-bottom: 1px solid var(--border); color: var(--secondary);">Account Type</th>
                <td style="padding: 15px; border-bottom: 1px solid var(--border);"><span class="badge badge-approved">Patient</span></td>
            </tr>
        </table>
    </div>
</div>
</body>
</html>

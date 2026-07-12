<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__. '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Patient.php';
require_once __DIR__ . '/../../classes/Doctor.php';
require_once __DIR__ . '/../../classes/Database.php';

Auth::requirePatient();

$db = Database::getInstance()->getConnection();
$stmt = $db->prepare
(
    "SELECT p.id AS patient_id,
            u.id,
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
    $row['id'], // this is user_id from select query (u.id)
    $row['patient_id'],
    $row['username'],
    $row['email'],
    $row['full_name'],
    $row['phone'],
    $row['address']
);
$doctorObj = new Doctor();
$doctors = $doctorObj->getAll();

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int)($_POST['doctor_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $reason = $_POST['reason'] ?? '';

    if ($doctorId && $date && $time && $reason) {
        if ($patient->bookAppointment($doctorId, $date, $time, $reason)) {
            $success = true;
        } else {
            $error = 'Failed to book appointment. Please try again.';
        }
    } else {
        $error = 'All fields are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> — Book Appointment</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../partials/patient_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📅 Book a New Appointment</h2>
        <p>Fill in the form below to request an appointment with a doctor.</p>
    </div>

    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <?php if ($success): ?>
            <div class="alert alert-success">
                ✅ Appointment booked successfully! It is now pending admin approval.
                <br><br>
                <a href="<?= APP_URL ?>/pages/patient/appointments.php" class="btn btn-sm btn-primary">View My Appointments</a>
            </div>
        <?php else: ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="doctor_id">Select Doctor & Specialization *</label>
                    <select name="doctor_id" id="doctor_id" style="width:100%; padding:12px; border:1px solid var(--border); border-radius:8px;" required>
                        <option value="">-- Choose a Doctor --</option>
                        <?php foreach ($doctors as $doc): ?>
                            <option value="<?= $doc['id'] ?>">
                                <?= htmlspecialchars($doc['full_name']) ?> (<?= htmlspecialchars($doc['specialization']) ?>) — Available: <?= htmlspecialchars($doc['available_days']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Appointment Date *</label>
                        <input type="date" id="date" name="date" min="<?= date('Y-m-day') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="time">Preferred Time *</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reason">Reason for Appointment * (This will be Encrypted)</label>
                    <textarea id="reason" name="reason" rows="4" style="width:100%; padding:12px; border:1px solid var(--border); border-radius:8px; font-family:inherit; box-sizing:border-box;" placeholder="Briefly describe your symptoms or reason for visit..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Submit Appointment Request</button>
            </form>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
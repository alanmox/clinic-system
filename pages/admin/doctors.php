<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Admin.php';
require_once __DIR__ . '/../../classes/Doctor.php';

// Hakikisha kuwa mtumiaji ni Admin (Security Control)
Auth::requireAdmin();

$admin = new Admin($_SESSION['user_id'], $_SESSION['username'], $_SESSION['email']);
$doctorObj = new Doctor();

$success = '';
$error = '';

// DHANA YA CRUD: CREATE, UPDATE & DELETE (Kuongeza, kuhariri na kufuta daktari)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['full_name'] ?? '');
        $spec = trim($_POST['specialization'] ?? '');
        $days = trim($_POST['available_days'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        if ($name && $spec && $days && $phone) {
            // Kuita method ya addDoctor iliyopo kwenye Admin class (Encapsulation)
            if ($admin->addDoctor($name, $spec, $days, $phone)) {
                $success = "Doctor added successfully!";
            } else {
                $error = "Failed to add doctor.";
            }
        } else {
            $error = "All fields are required.";
        }
    } elseif ($action === 'edit') {
        $id = (int)($_POST['doctor_id'] ?? 0);
        $name = trim($_POST['full_name'] ?? '');
        $spec = trim($_POST['specialization'] ?? '');
        $days = trim($_POST['available_days'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        
        if ($id && $name && $spec && $days && $phone) {
            // Kuita method ya updateDoctor ya Admin class (Encapsulation)
            if ($admin->updateDoctor($id, $name, $spec, $days, $phone)) {
                $success = "Doctor details updated successfully!";
            } else {
                $error = "Failed to update doctor details.";
            }
        } else {
            $error = "All fields are required.";
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['doctor_id'] ?? 0);
        if ($id) {
            // Kuita method ya deleteDoctor ya Admin class (Encapsulation)
            if ($admin->deleteDoctor($id)) {
                $success = "Doctor deleted successfully!";
            } else {
                $error = "Failed to delete doctor.";
            }
        }
    }
}

// DHANA YA SEARCH FUNCTIONALITY (Kutafuta Daktari)
$searchKeyword = trim($_GET['search'] ?? '');
if ($searchKeyword !== '') {
    // Kutumia method ya search ya Doctor class (Objects and encapsulation)
    $doctors = $doctorObj->search($searchKeyword);
} else {
    // Kusoma madaktari wote
    $doctors = $admin->getAllDoctors();
}

// Kwa ajili ya modal ya kuhariri (Edit) daktari
$editDoc = null;
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    $editDoc = $doctorObj->getById($editId);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Doctors</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <style>
        .form-container { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
        .form-card { flex: 1; min-width: 300px; }
        .list-card { flex: 2; min-width: 500px; }
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-bar input { flex: 1; padding: 10px; border: 1px solid var(--border); border-radius: 6px; }
        .action-btns { display: flex; gap: 5px; justify-content: center; }
        .btn-edit { background: var(--primary); color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-weight: 600; text-decoration: none; font-size: 0.85rem; }
        .btn-edit:hover { background: var(--primary-dark); }
    </style>
</head>
<body>

<?php include __DIR__ . '/../partials/admin_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>🩺 Manage Clinic Doctors</h2>
        <p>Add, edit, search, and delete healthcare providers.</p>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-container">
        <!-- FORM KADI: ADD / EDIT DOCTOR -->
        <div class="card form-card">
            <?php if ($editDoc): ?>
                <h3>✏️ Edit Doctor Details</h3>
                <form method="POST" action="doctors.php">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="doctor_id" value="<?= $editDoc['id'] ?>">
                    
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($editDoc['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="specialization">Specialization *</label>
                        <input type="text" id="specialization" name="specialization" value="<?= htmlspecialchars($editDoc['specialization']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="available_days">Available Days *</label>
                        <input type="text" id="available_days" name="available_days" value="<?= htmlspecialchars($editDoc['available_days']) ?>" placeholder="e.g. Mon, Wed, Fri" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($editDoc['phone']) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Save Changes</button>
                    <a href="doctors.php" class="btn btn-secondary btn-full mt-20 text-center" style="display:block; text-decoration:none;">Cancel Edit</a>
                </form>
            <?php else: ?>
                <h3>➕ Add New Doctor</h3>
                <form method="POST" action="doctors.php">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" placeholder="Dr. First Last" required>
                    </div>
                    <div class="form-group">
                        <label for="specialization">Specialization *</label>
                        <input type="text" id="specialization" name="specialization" placeholder="e.g. Pediatrics" required>
                    </div>
                    <div class="form-group">
                        <label for="available_days">Available Days *</label>
                        <input type="text" id="available_days" name="available_days" placeholder="e.g. Mon, Wed, Fri" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="text" id="phone" name="phone" placeholder="+255-7xx-xxxxxx" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-full">Add Provider</button>
                </form>
            <?php endif; ?>
        </div>

        <!-- DOCTORS TABLE CARD -->
        <div class="card list-card">
            <div class="card-header" style="flex-direction: column; align-items: stretch; gap: 10px;">
                <h3 style="margin:0;">📋 Doctor Directory</h3>
                
                <!-- SEARCH BAR (Searching doctors) -->
                <form method="GET" class="search-bar">
                    <input type="text" name="search" value="<?= htmlspecialchars($searchKeyword) ?>" placeholder="Search by name or specialization...">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <?php if ($searchKeyword !== ''): ?>
                        <a href="doctors.php" class="btn btn-secondary" style="text-decoration:none; padding:10px; display:inline-flex; align-items:center;">Clear</a>
                    <?php endif; ?>
                </form>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Available Days</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($doctors)): ?>
                        <tr><td colspan="5" class="text-center">No doctors found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($doctors as $doc): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($doc['full_name']) ?></strong></td>
                                <td><span style="color: var(--primary); font-weight:600;"><?= htmlspecialchars($doc['specialization']) ?></span></td>
                                <td><?= htmlspecialchars($doc['available_days']) ?></td>
                                <td><?= htmlspecialchars($doc['phone']) ?></td>
                                <td class="action-btns">
                                    <!-- EDIT LINK -->
                                    <a href="doctors.php?edit_id=<?= $doc['id'] ?><?= $searchKeyword ? '&search='.urlencode($searchKeyword) : '' ?>" class="btn-edit">Edit</a>
                                    
                                    <!-- DELETE FORM -->
                                    <form method="POST" action="doctors.php" onsubmit="return confirm('Are you sure you want to delete this doctor?');" style="display:inline;">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="doctor_id" value="<?= $doc['id'] ?>">
                                        <button type="submit" class="btn-cancel" style="padding: 6px 12px; font-size: 0.85rem;">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

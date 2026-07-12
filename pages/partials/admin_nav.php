<nav class="navbar navbar-admin">
    <div class="nav-brand">
        <span>🏥</span> <?= APP_NAME ?> <small class="admin-badge">ADMIN</small>
    </div>
    <ul class="nav-links">
        <li><a href="<?= APP_URL ?>/pages/admin/dashboard.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'dashboard') !== false ? 'active' : '' ?>">
            🏠 Dashboard</a></li>
        <li><a href="<?= APP_URL ?>/pages/admin/doctors.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'doctors') !== false ? 'active' : '' ?>">
            🩺 Doctors</a></li>
        <li><a href="<?= APP_URL ?>/pages/admin/appointments.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'appointments') !== false ? 'active' : '' ?>">
            📋 Appointments</a></li>
        <li><a href="<?= APP_URL ?>/pages/admin/patients.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'patients') !== false ? 'active' : '' ?>">
            👥 Patients</a></li>
        <li><a href="<?= APP_URL ?>/pages/admin/reports.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : '' ?>">
             Reports</a></li>
    </ul>
    <div class="nav-user">
        <span> <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="<?= APP_URL ?>/pages/logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
</nav>
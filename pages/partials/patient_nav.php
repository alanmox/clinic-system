<nav class="navbar">
    <div class="nav-brand">
        <span>🏥</span> <?= APP_NAME ?>
    </div>
    <ul class="nav-links">
        <li><a href="<?= APP_URL ?>/pages/patient/dashboard.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'dashboard') !== false ? 'active' : '' ?>">
            🏠 Dashboard</a></li>
        <li><a href="<?= APP_URL ?>/pages/patient/book_appointment.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'book') !== false ? 'active' : '' ?>">
            📅 Book Appointment</a></li>
        <li><a href="<?= APP_URL ?>/pages/patient/appointments.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'appointments') !== false ? 'active' : '' ?>">
            📋 My Appointments</a></li>
        <li><a href="<?= APP_URL ?>/pages/patient/profile.php"
               class="<?= strpos($_SERVER['PHP_SELF'], 'profile') !== false ? 'active' : '' ?>">
            👤 Profile</a></li>
    </ul>
    <div class="nav-user">
        <span><?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="<?= APP_URL ?>/pages/logout.php" class="btn btn-sm btn-danger">Logout</a>
    </div>
</nav>
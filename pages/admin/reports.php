<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../classes/Auth.php';
require_once __DIR__ . '/../../classes/Report.php';

// Hakikisha kuwa mtumiaji ni Admin kabla ya kuona ripoti (Security Control)
Auth::requireAdmin();

$report = new Report();

// DHANA YA REPORTING FEATURES (Mahitaji ya Assignment ya CBE):
$summary = $report->getSummary();
$monthlyStats = $report->appointmentsByMonth();
$doctorStats = $report->appointmentsByDoctor();
$recentAppointments = $report->recentAppointments(10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - System Reports</title>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <style>
        .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        @media(max-width: 768px) { .report-grid { grid-template-columns: 1fr; } }
        .bar-container { display: flex; align-items: center; gap: 10px; margin-top: 5px; }
        .bar-bg { background: #e2e8f0; height: 10px; flex: 1; border-radius: 5px; overflow: hidden; }
        .bar-fill { background: var(--primary); height: 100%; }
    </style>
</head>
<body>

<?php include __DIR__ . '/../partials/admin_nav.php'; ?>

<div class="main-content">
    <div class="page-header">
        <h2>📊 Clinic System Reports</h2>
        <p>Statistical summaries and monthly trends of the clinic operations.</p>
    </div>

    <!-- STATS SUMMARY CARD GRID -->
    <div class="stats-grid">
        <div class="stat-card stat-blue">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <h3><?= htmlspecialchars($summary['patients']) ?></h3>
                <p>Total Patients</p>
            </div>
        </div>
        <div class="stat-card stat-teal">
            <div class="stat-icon">🩺</div>
            <div class="stat-info">
                <h3><?= htmlspecialchars($summary['doctors']) ?></h3>
                <p>Active Doctors</p>
            </div>
        </div>
        <div class="stat-card stat-yellow">
            <div class="stat-icon">📋</div>
            <div class="stat-info">
                <h3><?= htmlspecialchars($summary['appointments']) ?></h3>
                <p>Total Bookings</p>
            </div>
        </div>
        <div class="stat-card stat-green">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3><?= htmlspecialchars($summary['completed']) ?></h3>
                <p>Completed Visits</p>
            </div>
        </div>
    </div>

    <div class="report-grid">
        <!-- RIPOTI KWA MWEZI -->
        <div class="card">
            <h3>📅 Appointments by Month</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Total</th>
                        <th>Approved</th>
                        <th>Pending</th>
                        <th>Cancelled</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($monthlyStats)): ?>
                        <tr><td colspan="5" class="text-center">No data available.</td></tr>
                    <?php else: ?>
                        <?php foreach ($monthlyStats as $row): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['month']) ?></strong></td>
                                <td><?= htmlspecialchars($row['total']) ?></td>
                                <td><span style="color:green; font-weight:600;"><?= htmlspecialchars($row['approved'] ?? 0) ?></span></td>
                                <td><span style="color:orange; font-weight:600;"><?= htmlspecialchars($row['pending'] ?? 0) ?></span></td>
                                <td><span style="color:red; font-weight:600;"><?= htmlspecialchars($row['cancelled'] ?? 0) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- RIPOTI KWA DAKTARI -->
        <div class="card">
            <h3>🩺 Appointments by Doctor</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Doctor Name</th>
                        <th>Specialization</th>
                        <th>Total Bookings</th>
                        <th>Workload Share</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($doctorStats)): ?>
                        <tr><td colspan="4" class="text-center">No data available.</td></tr>
                    <?php else: ?>
                        <?php 
                        $totalBookings = array_sum(array_column($doctorStats, 'total')) ?: 1;
                        foreach ($doctorStats as $row): 
                            $pct = round(($row['total'] / $totalBookings) * 100);
                        ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['full_name']) ?></strong></td>
                                <td><?= htmlspecialchars($row['specialization']) ?></td>
                                <td><?= htmlspecialchars($row['total']) ?> appointments</td>
                                <td>
                                    <div class="bar-container">
                                        <div class="bar-bg">
                                            <div class="bar-fill" style="width: <?= $pct ?>%;"></div>
                                        </div>
                                        <small><?= $pct ?>%</small>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RECENT BOOKINGS (WITH DECRYPTION) -->
    <div class="card">
        <h3>📋 Recent Appointment Activity (Decrypted Details)</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Patient Name</th>
                    <th>Doctor Name</th>
                    <th>Date & Time</th>
                    <th>Reason (Decrypted)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentAppointments)): ?>
                    <tr><td colspan="5" class="text-center">No recent appointment requests.</td></tr>
                <?php else: ?>
                    <?php foreach ($recentAppointments as $app): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($app['patient_name']) ?></strong></td>
                            <td><?= htmlspecialchars($app['doctor_name']) ?></td>
                            <td>📅 <?= htmlspecialchars($app['date']) ?> <br> ⏰ <?= htmlspecialchars($app['time']) ?></td>
                            <td style="max-width: 300px;"><small><?= htmlspecialchars($app['reason']) ?></small></td>
                            <td>
                                <span class="status-badge status-<?= strtolower($app['status']) ?>">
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

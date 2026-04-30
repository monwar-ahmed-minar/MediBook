<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar sidebar-admin" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials admin-avatar">A</div>
            <div class="sidebar-user-info">
                <strong><?= sanitize($_SESSION['user_name'] ?? 'Admin') ?></strong>
                <span>System Administrator</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-item active"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/doctors" class="nav-item"><i class="fa fa-user-md"></i> Manage Doctors</a>
            <a href="<?= BASE_URL ?>/admin/patients" class="nav-item"><i class="fa fa-users"></i> Manage Patients</a>
            <a href="<?= BASE_URL ?>/admin/appointments" class="nav-item"><i class="fa fa-calendar-alt"></i> All Appointments</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Admin Dashboard</h1>
                <p class="subtitle">System overview — <?= date('l, F j, Y') ?></p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid stats-grid-3">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="fa fa-users"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $userStats['total'] ?></div>
                    <div class="stat-label">Total Patients</div>
                    <div class="stat-sub"><?= $userStats['active'] ?> active</div>
                </div>
            </div>
            <div class="stat-card stat-teal">
                <div class="stat-icon"><i class="fa fa-user-md"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $doctorStats['total'] ?></div>
                    <div class="stat-label">Total Doctors</div>
                    <div class="stat-sub"><?= $doctorStats['approved'] ?> approved · <?= $doctorStats['pending'] ?> pending</div>
                </div>
            </div>
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="fa fa-calendar-alt"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $appointmentStats['total'] ?></div>
                    <div class="stat-label">Total Appointments</div>
                    <div class="stat-sub"><?= $appointmentStats['today'] ?> today</div>
                </div>
            </div>
            <div class="stat-card stat-yellow">
                <div class="stat-icon"><i class="fa fa-clock"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $appointmentStats['pending'] ?></div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="stat-card stat-purple">
                <div class="stat-icon"><i class="fa fa-check-double"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $appointmentStats['completed'] ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
            <div class="stat-card stat-red">
                <div class="stat-icon"><i class="fa fa-times-circle"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $appointmentStats['cancelled'] ?></div>
                    <div class="stat-label">Cancelled</div>
                </div>
            </div>
        </div>

        <div class="dashboard-grid-2">
            <!-- Pending Doctor Approvals -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-user-md text-warning"></i> Pending Doctor Approvals</h3>
                    <a href="<?= BASE_URL ?>/admin/doctors" class="link-sm">All doctors →</a>
                </div>
                <div class="card-body">
                    <?php if (empty($pendingDoctors)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">✅</div>
                            <p>No pending approvals.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pendingDoctors as $doc): ?>
                        <div class="pending-doctor-item">
                            <div class="avatar-sm">👨‍⚕️</div>
                            <div class="pending-doc-info">
                                <strong>Dr. <?= sanitize($doc['full_name']) ?></strong>
                                <span><?= sanitize($doc['specialization']) ?> · <?= sanitize($doc['qualification'] ?? '') ?></span>
                            </div>
                            <div class="pending-actions">
                                <a href="<?= BASE_URL ?>/admin/approve-doctor/<?= $doc['id'] ?>"
                                   class="btn btn-sm btn-success"
                                   onclick="return confirm('Approve Dr. <?= sanitize($doc['full_name']) ?>?')">
                                    <i class="fa fa-check"></i>
                                </a>
                                <a href="<?= BASE_URL ?>/admin/reject-doctor/<?= $doc['id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Reject this doctor?')">
                                    <i class="fa fa-times"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-calendar"></i> Recent Appointments</h3>
                    <a href="<?= BASE_URL ?>/admin/appointments" class="link-sm">View all →</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentAppointments)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">📅</div>
                            <p>No appointments yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="appointment-list">
                            <?php foreach ($recentAppointments as $appt): ?>
                            <div class="appointment-item">
                                <div class="appt-info">
                                    <strong><?= sanitize($appt['patient_name']) ?></strong>
                                    <span>→ Dr. <?= sanitize($appt['doctor_name']) ?></span>
                                    <span class="appt-date">
                                        <i class="fa fa-calendar-day"></i>
                                        <?= formatDate($appt['appointment_date']) ?> <?= formatTime($appt['appointment_time'] ?? '') ?>
                                    </span>
                                </div>
                                <span class="badge <?= getStatusBadgeClass($appt['status']) ?>"><?= ucfirst($appt['status']) ?></span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

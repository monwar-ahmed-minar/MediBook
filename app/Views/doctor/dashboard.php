<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials"><?= strtoupper(substr($doctor['full_name'], 0, 2)) ?></div>
            <div class="sidebar-user-info">
                <strong>Dr. <?= sanitize($doctor['full_name']) ?></strong>
                <span><?= sanitize($doctor['specialization']) ?></span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/doctor/dashboard" class="nav-item active"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/doctor/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> Appointments</a>
            <a href="<?= BASE_URL ?>/doctor/schedule" class="nav-item"><i class="fa fa-clock"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/doctor/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/doctor-logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Welcome, Dr. <?= sanitize(explode(' ', $doctor['full_name'])[0]) ?> 👋</h1>
                <p class="subtitle">Here's your practice overview for <?= date('l, F j') ?></p>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="fa fa-calendar-alt"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['total'] ?></div>
                    <div class="stat-label">Total Appointments</div>
                </div>
            </div>
            <div class="stat-card stat-yellow">
                <div class="stat-icon"><i class="fa fa-clock"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['pending'] ?></div>
                    <div class="stat-label">Pending</div>
                </div>
            </div>
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="fa fa-calendar-day"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['today'] ?></div>
                    <div class="stat-label">Today</div>
                </div>
            </div>
            <div class="stat-card stat-purple">
                <div class="stat-icon"><i class="fa fa-check-double"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['completed'] ?></div>
                    <div class="stat-label">Completed</div>
                </div>
            </div>
        </div>

        <!-- Today's Appointments -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-calendar-day"></i> Today's Appointments</h3>
                <a href="<?= BASE_URL ?>/doctor/appointments" class="link-sm">View all →</a>
            </div>
            <div class="card-body">
                <?php if (empty($todayAppointments)): ?>
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <p>No appointments scheduled for today.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Phone</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todayAppointments as $appt): ?>
                            <tr>
                                <td><strong><?= formatTime($appt['appointment_time']) ?></strong></td>
                                <td><?= sanitize($appt['patient_name']) ?></td>
                                <td><?= sanitize($appt['patient_phone'] ?? 'N/A') ?></td>
                                <td><?= truncateText(sanitize($appt['symptoms'] ?? '—'), 40) ?></td>
                                <td><span class="badge <?= getStatusBadgeClass($appt['status']) ?>"><?= ucfirst($appt['status']) ?></span></td>
                                <td>
                                    <form method="POST" action="<?= BASE_URL ?>/appointment/doctor-update" class="inline-form">
                                        <input type="hidden" name="appointment_id" value="<?= $appt['id'] ?>">
                                        <select name="status" class="form-select-sm">
                                            <option value="confirmed" <?= $appt['status']==='confirmed'?'selected':'' ?>>Confirm</option>
                                            <option value="completed" <?= $appt['status']==='completed'?'selected':'' ?>>Complete</option>
                                            <option value="cancelled" <?= $appt['status']==='cancelled'?'selected':'' ?>>Cancel</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

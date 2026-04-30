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
            <a href="<?= BASE_URL ?>/admin/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/doctors" class="nav-item"><i class="fa fa-user-md"></i> Manage Doctors</a>
            <a href="<?= BASE_URL ?>/admin/patients" class="nav-item"><i class="fa fa-users"></i> Manage Patients</a>
            <a href="<?= BASE_URL ?>/admin/appointments" class="nav-item active"><i class="fa fa-calendar-alt"></i> All Appointments</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>All Appointments</h1>
                <p class="subtitle">Complete system-wide appointment records</p>
            </div>
        </div>

        <!-- Status Filter Tabs -->
        <div class="tab-filters">
            <button class="tab-btn active" data-filter="all">All</button>
            <button class="tab-btn" data-filter="pending">Pending</button>
            <button class="tab-btn" data-filter="confirmed">Confirmed</button>
            <button class="tab-btn" data-filter="completed">Completed</button>
            <button class="tab-btn" data-filter="cancelled">Cancelled</button>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($appointments)): ?>
                    <div class="empty-state py-5">
                        <div class="empty-icon">📅</div>
                        <p>No appointments in the system yet.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="appointmentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Booked On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $i => $appt): ?>
                            <tr data-status="<?= $appt['status'] ?>">
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <strong><?= sanitize($appt['patient_name']) ?></strong><br>
                                    <small><?= sanitize($appt['patient_email']) ?></small>
                                </td>
                                <td>
                                    Dr. <?= sanitize($appt['doctor_name']) ?><br>
                                    <small><?= sanitize($appt['specialization']) ?></small>
                                </td>
                                <td><?= formatDate($appt['appointment_date']) ?></td>
                                <td><?= formatTime($appt['appointment_time']) ?></td>
                                <td>
                                    <span class="badge <?= getStatusBadgeClass($appt['status']) ?>">
                                        <?= ucfirst($appt['status']) ?>
                                    </span>
                                </td>
                                <td><?= formatDate($appt['created_at']) ?></td>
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

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('#appointmentsTable tbody tr').forEach(row => {
            row.style.display = (filter === 'all' || row.dataset.status === filter) ? '' : 'none';
        });
    });
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

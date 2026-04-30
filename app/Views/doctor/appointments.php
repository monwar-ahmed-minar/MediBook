<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials"><?= strtoupper(substr($_SESSION['doctor_name'] ?? 'D', 0, 2)) ?></div>
            <div class="sidebar-user-info">
                <strong>Dr. <?= sanitize($_SESSION['doctor_name'] ?? '') ?></strong>
                <span><?= sanitize($_SESSION['doctor_spec'] ?? '') ?></span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/doctor/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/doctor/appointments" class="nav-item active"><i class="fa fa-calendar-check"></i> Appointments</a>
            <a href="<?= BASE_URL ?>/doctor/schedule" class="nav-item"><i class="fa fa-clock"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/doctor/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/doctor-logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>All Appointments</h1>
                <p class="subtitle">Manage and update your patient appointments</p>
            </div>
        </div>

        <!-- Tab Filters -->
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
                        <h3>No Appointments Yet</h3>
                        <p>Patient bookings will appear here once made.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="appointmentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Update Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $i => $appt): ?>
                            <tr data-status="<?= $appt['status'] ?>">
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <strong><?= sanitize($appt['patient_name']) ?></strong><br>
                                    <small><?= sanitize($appt['patient_email']) ?></small><br>
                                    <small><?= sanitize($appt['patient_phone'] ?? '') ?></small>
                                </td>
                                <td><?= formatDate($appt['appointment_date']) ?></td>
                                <td><?= formatTime($appt['appointment_time']) ?></td>
                                <td><?= truncateText(sanitize($appt['symptoms'] ?? '—'), 50) ?></td>
                                <td><span class="badge <?= getStatusBadgeClass($appt['status']) ?>"><?= ucfirst($appt['status']) ?></span></td>
                                <td>
                                    <?php if (!in_array($appt['status'], ['completed', 'cancelled'])): ?>
                                    <button class="btn btn-sm btn-outline"
                                        onclick="openUpdateModal(<?= $appt['id'] ?>, '<?= $appt['status'] ?>')">
                                        <i class="fa fa-edit"></i> Update
                                    </button>
                                    <?php else: ?>
                                    <span class="text-muted">—</span>
                                    <?php endif; ?>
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

<!-- Update Modal -->
<div class="modal-overlay" id="updateModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa fa-edit"></i> Update Appointment</h3>
            <button onclick="document.getElementById('updateModal').style.display='none'" class="modal-close">×</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="<?= BASE_URL ?>/appointment/doctor-update">
                <input type="hidden" name="appointment_id" id="updateApptId">
                <div class="form-group">
                    <label>New Status</label>
                    <select name="status" id="updateStatus" class="form-input form-select">
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Doctor's Notes (optional)</label>
                    <textarea name="notes" class="form-input form-textarea" rows="3"
                        placeholder="Add any notes about this appointment..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="document.getElementById('updateModal').style.display='none'" class="btn btn-outline">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Update</button>
                </div>
            </form>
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

function openUpdateModal(id, currentStatus) {
    document.getElementById('updateApptId').value = id;
    document.getElementById('updateStatus').value = currentStatus === 'pending' ? 'confirmed' : currentStatus;
    document.getElementById('updateModal').style.display = 'flex';
}
document.getElementById('updateModal').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

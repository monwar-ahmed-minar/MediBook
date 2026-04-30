<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials"><?= strtoupper(substr($_SESSION['user_name'] ?? 'P', 0, 2)) ?></div>
            <div class="sidebar-user-info">
                <strong><?= sanitize($_SESSION['user_name'] ?? '') ?></strong>
                <span>Patient</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/patient/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/appointment/book" class="nav-item"><i class="fa fa-plus-circle"></i> Book Appointment</a>
            <a href="<?= BASE_URL ?>/patient/appointments" class="nav-item active"><i class="fa fa-calendar-check"></i> My Appointments</a>
            <a href="<?= BASE_URL ?>/patient/doctors" class="nav-item"><i class="fa fa-user-md"></i> Find Doctors</a>
            <a href="<?= BASE_URL ?>/patient/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>My Appointments</h1>
                <p class="subtitle">View and manage all your appointments</p>
            </div>
            <a href="<?= BASE_URL ?>/appointment/book" class="btn btn-primary">
                <i class="fa fa-plus"></i> Book New
            </a>
        </div>

        <!-- Filter Tabs -->
        <div class="tab-filters">
            <button class="tab-btn active" data-filter="all">All</button>
            <button class="tab-btn" data-filter="pending">Pending</button>
            <button class="tab-btn" data-filter="confirmed">Confirmed</button>
            <button class="tab-btn" data-filter="completed">Completed</button>
            <button class="tab-btn" data-filter="cancelled">Cancelled</button>
        </div>

        <!-- Appointments Table -->
        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($appointments)): ?>
                    <div class="empty-state py-5">
                        <div class="empty-icon">📅</div>
                        <h3>No Appointments Found</h3>
                        <p>You haven't booked any appointments yet.</p>
                        <a href="<?= BASE_URL ?>/appointment/book" class="btn btn-primary">Book Your First Appointment</a>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="appointmentsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Symptoms</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($appointments as $i => $appt): ?>
                            <tr data-status="<?= $appt['status'] ?>">
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div class="table-doctor-cell">
                                        <div class="avatar-xs">👨‍⚕️</div>
                                        <div>
                                            <strong>Dr. <?= sanitize($appt['doctor_name']) ?></strong>
                                            <small><?= sanitize($appt['specialization']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <i class="fa fa-calendar-day text-primary"></i>
                                    <?= formatDate($appt['appointment_date']) ?>
                                </td>
                                <td>
                                    <i class="fa fa-clock text-primary"></i>
                                    <?= formatTime($appt['appointment_time']) ?>
                                </td>
                                <td>
                                    <span title="<?= sanitize($appt['symptoms'] ?? '') ?>">
                                        <?= truncateText(sanitize($appt['symptoms'] ?? 'N/A'), 40) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= getStatusBadgeClass($appt['status']) ?>">
                                        <?= ucfirst($appt['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="<?= BASE_URL ?>/appointment/view/<?= $appt['id'] ?>"
                                           class="btn btn-sm btn-outline" title="View">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <?php if (!in_array($appt['status'], ['cancelled', 'completed'])): ?>
                                        <button class="btn btn-sm btn-danger"
                                            onclick="openCancelModal(<?= $appt['id'] ?>)" title="Cancel">
                                            <i class="fa fa-times"></i>
                                        </button>
                                        <?php endif; ?>
                                    </div>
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

<!-- CANCEL MODAL -->
<div class="modal-overlay" id="cancelModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa fa-exclamation-triangle text-warning"></i> Cancel Appointment</h3>
            <button onclick="closeCancelModal()" class="modal-close">×</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to cancel this appointment?</p>
            <form method="POST" action="<?= BASE_URL ?>/appointment/cancel" id="cancelForm">
                <input type="hidden" name="appointment_id" id="cancelAppointmentId">
                <div class="form-group">
                    <label>Reason for cancellation (optional)</label>
                    <textarea name="reason" class="form-input form-textarea" rows="3"
                        placeholder="Please tell us why you're cancelling..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="closeCancelModal()" class="btn btn-outline">Keep it</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Tab filtering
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

function openCancelModal(id) {
    document.getElementById('cancelAppointmentId').value = id;
    document.getElementById('cancelModal').style.display = 'flex';
}
function closeCancelModal() {
    document.getElementById('cancelModal').style.display = 'none';
}
// Close on backdrop click
document.getElementById('cancelModal').addEventListener('click', function(e) {
    if (e.target === this) closeCancelModal();
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

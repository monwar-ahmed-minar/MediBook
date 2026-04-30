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
            <a href="<?= BASE_URL ?>/admin/doctors" class="nav-item active"><i class="fa fa-user-md"></i> Manage Doctors</a>
            <a href="<?= BASE_URL ?>/admin/patients" class="nav-item"><i class="fa fa-users"></i> Manage Patients</a>
            <a href="<?= BASE_URL ?>/admin/appointments" class="nav-item"><i class="fa fa-calendar-alt"></i> All Appointments</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Manage Doctors</h1>
                <p class="subtitle">Approve, deactivate, or remove doctor accounts</p>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="tab-filters">
            <button class="tab-btn active" data-filter="all">All</button>
            <button class="tab-btn" data-filter="approved">Approved</button>
            <button class="tab-btn" data-filter="pending">Pending</button>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($doctors)): ?>
                    <div class="empty-state py-5">
                        <div class="empty-icon">👨‍⚕️</div>
                        <p>No doctors registered yet.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table" id="doctorsTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Doctor</th>
                                <th>Specialization</th>
                                <th>Experience</th>
                                <th>Fee</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($doctors as $i => $doc): ?>
                            <tr data-filter="<?= $doc['is_approved'] ? 'approved' : 'pending' ?>">
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <div>
                                        <strong>Dr. <?= sanitize($doc['full_name']) ?></strong><br>
                                        <small><?= sanitize($doc['email']) ?></small><br>
                                        <small><?= sanitize($doc['phone'] ?? '') ?></small>
                                    </div>
                                </td>
                                <td>
                                    <span class="specialization-badge"><?= sanitize($doc['specialization']) ?></span><br>
                                    <small><?= sanitize($doc['qualification'] ?? '') ?></small>
                                </td>
                                <td><?= (int)$doc['experience_years'] ?> yrs</td>
                                <td>৳<?= number_format($doc['consultation_fee'], 0) ?></td>
                                <td>
                                    <?php if ($doc['is_approved'] && $doc['is_active']): ?>
                                        <span class="badge badge-success">Approved</span>
                                    <?php elseif (!$doc['is_approved'] && $doc['is_active']): ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <?php if (!$doc['is_approved']): ?>
                                        <a href="<?= BASE_URL ?>/admin/approve-doctor/<?= $doc['id'] ?>"
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Approve this doctor?')"
                                           title="Approve">
                                            <i class="fa fa-check"></i> Approve
                                        </a>
                                        <?php else: ?>
                                        <a href="<?= BASE_URL ?>/admin/reject-doctor/<?= $doc['id'] ?>"
                                           class="btn btn-sm btn-warning"
                                           onclick="return confirm('Deactivate this doctor?')"
                                           title="Deactivate">
                                            <i class="fa fa-ban"></i>
                                        </a>
                                        <?php endif; ?>
                                        <a href="<?= BASE_URL ?>/admin/delete-doctor/<?= $doc['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Permanently delete Dr. <?= sanitize($doc['full_name']) ?>? This cannot be undone.')"
                                           title="Delete">
                                            <i class="fa fa-trash"></i>
                                        </a>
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

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('#doctorsTable tbody tr').forEach(row => {
            row.style.display = (filter === 'all' || row.dataset.filter === filter) ? '' : 'none';
        });
    });
});
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

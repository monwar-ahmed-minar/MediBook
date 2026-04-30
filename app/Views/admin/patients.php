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
            <a href="<?= BASE_URL ?>/admin/patients" class="nav-item active"><i class="fa fa-users"></i> Manage Patients</a>
            <a href="<?= BASE_URL ?>/admin/appointments" class="nav-item"><i class="fa fa-calendar-alt"></i> All Appointments</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Manage Patients</h1>
                <p class="subtitle">View and manage all registered patient accounts</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <?php if (empty($patients)): ?>
                    <div class="empty-state py-5">
                        <div class="empty-icon">👤</div>
                        <p>No patients registered yet.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <strong><?= sanitize($p['full_name']) ?></strong><br>
                                    <small><?= sanitize($p['email']) ?></small>
                                </td>
                                <td><?= sanitize($p['phone'] ?? 'N/A') ?></td>
                                <td><?= ucfirst($p['gender'] ?? 'N/A') ?></td>
                                <td><?= formatDate($p['created_at']) ?></td>
                                <td>
                                    <span class="badge <?= $p['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                                        <?= $p['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>/admin/toggle-patient/<?= $p['id'] ?>"
                                       class="btn btn-sm <?= $p['is_active'] ? 'btn-warning' : 'btn-success' ?>"
                                       onclick="return confirm('<?= $p['is_active'] ? 'Deactivate' : 'Activate' ?> this patient?')">
                                        <i class="fa <?= $p['is_active'] ? 'fa-ban' : 'fa-check' ?>"></i>
                                        <?= $p['is_active'] ? 'Deactivate' : 'Activate' ?>
                                    </a>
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

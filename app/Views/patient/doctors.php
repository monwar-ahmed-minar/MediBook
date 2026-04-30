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
            <a href="<?= BASE_URL ?>/patient/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> My Appointments</a>
            <a href="<?= BASE_URL ?>/patient/doctors" class="nav-item active"><i class="fa fa-user-md"></i> Find Doctors</a>
            <a href="<?= BASE_URL ?>/patient/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Find Doctors</h1>
                <p class="subtitle">Browse our qualified specialist doctors</p>
            </div>
        </div>

        <!-- Specialization Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="spec-filter-row">
                    <a href="<?= BASE_URL ?>/patient/doctors" class="spec-filter-btn <?= empty($selected) ? 'active' : '' ?>">All</a>
                    <?php foreach ($specializations as $spec): ?>
                    <a href="<?= BASE_URL ?>/patient/doctors?specialization=<?= urlencode($spec['specialization']) ?>"
                       class="spec-filter-btn <?= $selected === $spec['specialization'] ? 'active' : '' ?>">
                        <?= sanitize($spec['specialization']) ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Doctors Grid -->
        <?php if (empty($doctors)): ?>
            <div class="empty-state">
                <div class="empty-icon">👨‍⚕️</div>
                <h3>No doctors found</h3>
                <p>No doctors available for this specialization yet.</p>
            </div>
        <?php else: ?>
        <div class="doctors-grid">
            <?php foreach ($doctors as $doc): ?>
            <div class="doctor-card">
                <div class="doctor-avatar">
                    <?php if (!empty($doc['profile_image'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= sanitize($doc['profile_image']) ?>" alt="Dr. <?= sanitize($doc['full_name']) ?>">
                    <?php else: ?>
                        <div class="avatar-placeholder">👨‍⚕️</div>
                    <?php endif; ?>
                </div>
                <div class="doctor-info">
                    <h3>Dr. <?= sanitize($doc['full_name']) ?></h3>
                    <span class="specialization-badge"><?= sanitize($doc['specialization']) ?></span>
                    <p class="doctor-qual"><?= sanitize($doc['qualification'] ?? '') ?></p>
                    <?php if (!empty($doc['bio'])): ?>
                    <p class="doctor-bio"><?= truncateText(sanitize($doc['bio']), 80) ?></p>
                    <?php endif; ?>
                    <div class="doctor-meta">
                        <span><i class="fa fa-briefcase-medical"></i> <?= (int)$doc['experience_years'] ?> yrs</span>
                        <span><i class="fa fa-money-bill-wave"></i> ৳<?= number_format($doc['consultation_fee'], 0) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>/appointment/book?doctor_id=<?= $doc['id'] ?>"
                       class="btn btn-primary btn-sm btn-full">
                        <i class="fa fa-calendar-plus"></i> Book Appointment
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

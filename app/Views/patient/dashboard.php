<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="sidebar-avatar">
                <?php if (!empty($user['profile_image'])): ?>
                    <img src="<?= BASE_URL ?>/uploads/<?= sanitize($user['profile_image']) ?>" alt="profile">
                <?php else: ?>
                    <div class="avatar-initials"><?= strtoupper(substr($user['full_name'], 0, 2)) ?></div>
                <?php endif; ?>
            </div>
            <div class="sidebar-user-info">
                <strong><?= sanitize($user['full_name']) ?></strong>
                <span>Patient</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/patient/dashboard" class="nav-item active">
                <i class="fa fa-th-large"></i> Dashboard
            </a>
            <a href="<?= BASE_URL ?>/appointment/book" class="nav-item">
                <i class="fa fa-plus-circle"></i> Book Appointment
            </a>
            <a href="<?= BASE_URL ?>/patient/appointments" class="nav-item">
                <i class="fa fa-calendar-check"></i> My Appointments
            </a>
            <a href="<?= BASE_URL ?>/patient/doctors" class="nav-item">
                <i class="fa fa-user-md"></i> Find Doctors
            </a>
            <a href="<?= BASE_URL ?>/patient/profile" class="nav-item">
                <i class="fa fa-user-cog"></i> My Profile
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout">
                <i class="fa fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Good <?= date('H') < 12 ? 'Morning' : (date('H') < 18 ? 'Afternoon' : 'Evening') ?>, <?= sanitize(explode(' ', $user['full_name'])[0]) ?> 👋</h1>
                <p class="subtitle">Here's your health summary for today, <?= date('l, F j') ?></p>
            </div>
            <a href="<?= BASE_URL ?>/appointment/book" class="btn btn-primary">
                <i class="fa fa-plus"></i> New Appointment
            </a>
        </div>

        <!-- STATS CARDS -->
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
                <div class="stat-icon"><i class="fa fa-calendar-check"></i></div>
                <div class="stat-info">
                    <div class="stat-value"><?= $stats['upcoming'] ?></div>
                    <div class="stat-label">Upcoming</div>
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

        <div class="dashboard-grid-2">
            <!-- RECENT APPOINTMENTS -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-calendar"></i> Recent Appointments</h3>
                    <a href="<?= BASE_URL ?>/patient/appointments" class="link-sm">View all →</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentAppointments)): ?>
                        <div class="empty-state">
                            <div class="empty-icon">📅</div>
                            <p>No appointments yet</p>
                            <a href="<?= BASE_URL ?>/appointment/book" class="btn btn-primary btn-sm">Book Now</a>
                        </div>
                    <?php else: ?>
                        <div class="appointment-list">
                            <?php foreach ($recentAppointments as $appt): ?>
                            <div class="appointment-item">
                                <div class="appt-doctor-avatar">
                                    <?php if (!empty($appt['doctor_image'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/<?= sanitize($appt['doctor_image']) ?>" alt="">
                                    <?php else: ?>
                                        <div class="avatar-sm">👨‍⚕️</div>
                                    <?php endif; ?>
                                </div>
                                <div class="appt-info">
                                    <strong>Dr. <?= sanitize($appt['doctor_name']) ?></strong>
                                    <span><?= sanitize($appt['specialization']) ?></span>
                                    <span class="appt-date">
                                        <i class="fa fa-calendar-day"></i>
                                        <?= formatDate($appt['appointment_date']) ?> at <?= formatTime($appt['appointment_time']) ?>
                                    </span>
                                </div>
                                <div class="appt-status">
                                    <span class="badge <?= getStatusBadgeClass($appt['status']) ?>">
                                        <?= ucfirst($appt['status']) ?>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- QUICK BOOK - Featured Doctors -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-user-md"></i> Quick Book</h3>
                    <a href="<?= BASE_URL ?>/patient/doctors" class="link-sm">All doctors →</a>
                </div>
                <div class="card-body">
                    <?php foreach (array_slice($doctors, 0, 4) as $doc): ?>
                    <div class="quick-doctor-item">
                        <div class="avatar-sm">👨‍⚕️</div>
                        <div class="quick-doc-info">
                            <strong>Dr. <?= sanitize($doc['full_name']) ?></strong>
                            <span><?= sanitize($doc['specialization']) ?></span>
                        </div>
                        <a href="<?= BASE_URL ?>/appointment/book?doctor_id=<?= $doc['id'] ?>"
                           class="btn btn-outline btn-sm">Book</a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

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
                <h1>Appointment Details</h1>
                <p class="subtitle">Full details of your booking</p>
            </div>
            <a href="<?= BASE_URL ?>/patient/appointments" class="btn btn-outline">
                <i class="fa fa-arrow-left"></i> Back to Appointments
            </a>
        </div>

        <div class="detail-grid">
            <!-- Left: Appointment Info -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-calendar-alt"></i> Appointment Info</h3>
                    <span class="badge <?= getStatusBadgeClass($appointment['status']) ?> badge-lg">
                        <?= ucfirst($appointment['status']) ?>
                    </span>
                </div>
                <div class="card-body">
                    <div class="detail-rows">
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-hashtag"></i> Booking ID</span>
                            <span class="detail-value">#<?= str_pad($appointment['id'], 5, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-calendar-day"></i> Date</span>
                            <span class="detail-value"><?= formatDate($appointment['appointment_date']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-clock"></i> Time</span>
                            <span class="detail-value"><?= formatTime($appointment['appointment_time']) ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-calendar-plus"></i> Booked On</span>
                            <span class="detail-value"><?= formatDate($appointment['created_at']) ?></span>
                        </div>
                        <?php if (!empty($appointment['symptoms'])): ?>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-notes-medical"></i> Symptoms</span>
                            <span class="detail-value"><?= sanitize($appointment['symptoms']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($appointment['notes'])): ?>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-file-medical"></i> Doctor's Notes</span>
                            <span class="detail-value"><?= sanitize($appointment['notes']) ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($appointment['status'] === 'cancelled' && !empty($appointment['cancellation_reason'])): ?>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-times-circle text-danger"></i> Cancel Reason</span>
                            <span class="detail-value text-danger"><?= sanitize($appointment['cancellation_reason']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!in_array($appointment['status'], ['cancelled', 'completed'])): ?>
                    <div class="mt-4">
                        <button class="btn btn-danger" onclick="document.getElementById('cancelModal').style.display='flex'">
                            <i class="fa fa-times-circle"></i> Cancel This Appointment
                        </button>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right: Doctor Info -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-user-md"></i> Doctor Information</h3>
                </div>
                <div class="card-body">
                    <div class="doctor-detail-profile">
                        <div class="doctor-detail-avatar">👨‍⚕️</div>
                        <div>
                            <h2>Dr. <?= sanitize($doctor['full_name']) ?></h2>
                            <span class="specialization-badge"><?= sanitize($doctor['specialization']) ?></span>
                        </div>
                    </div>
                    <div class="detail-rows mt-3">
                        <?php if (!empty($doctor['qualification'])): ?>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-graduation-cap"></i> Qualification</span>
                            <span class="detail-value"><?= sanitize($doctor['qualification']) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-briefcase-medical"></i> Experience</span>
                            <span class="detail-value"><?= (int)$doctor['experience_years'] ?> years</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-phone"></i> Phone</span>
                            <span class="detail-value"><?= sanitize($doctor['phone'] ?? 'N/A') ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label"><i class="fa fa-money-bill-wave"></i> Consultation Fee</span>
                            <span class="detail-value fee-highlight">৳<?= number_format($doctor['consultation_fee'], 0) ?></span>
                        </div>
                        <?php if (!empty($doctor['bio'])): ?>
                        <div class="detail-row align-top">
                            <span class="detail-label"><i class="fa fa-info-circle"></i> About</span>
                            <span class="detail-value"><?= sanitize($doctor['bio']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div class="modal-overlay" id="cancelModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa fa-exclamation-triangle text-warning"></i> Cancel Appointment</h3>
            <button onclick="document.getElementById('cancelModal').style.display='none'" class="modal-close">×</button>
        </div>
        <div class="modal-body">
            <form method="POST" action="<?= BASE_URL ?>/appointment/cancel">
                <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                <div class="form-group">
                    <label>Reason (optional)</label>
                    <textarea name="reason" class="form-input form-textarea" rows="3" placeholder="Why are you cancelling?"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" onclick="document.getElementById('cancelModal').style.display='none'" class="btn btn-outline">Keep it</button>
                    <button type="submit" class="btn btn-danger">Yes, Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

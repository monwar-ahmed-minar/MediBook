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
            <a href="<?= BASE_URL ?>/doctor/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/doctor/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> Appointments</a>
            <a href="<?= BASE_URL ?>/doctor/schedule" class="nav-item"><i class="fa fa-clock"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/doctor/profile" class="nav-item active"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/doctor-logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>My Profile</h1>
                <p class="subtitle">Update your professional information</p>
            </div>
        </div>

        <div class="profile-grid">
            <!-- Profile Card -->
            <div class="card profile-card-left">
                <div class="card-body text-center">
                    <div class="profile-big-avatar">
                        <?php if (!empty($doctor['profile_image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= sanitize($doctor['profile_image']) ?>" alt="Profile">
                        <?php else: ?>
                            <div class="avatar-large"><?= strtoupper(substr($doctor['full_name'], 0, 2)) ?></div>
                        <?php endif; ?>
                    </div>
                    <h2>Dr. <?= sanitize($doctor['full_name']) ?></h2>
                    <span class="specialization-badge"><?= sanitize($doctor['specialization']) ?></span>
                    <div class="profile-meta">
                        <p><i class="fa fa-envelope"></i> <?= sanitize($doctor['email']) ?></p>
                        <p><i class="fa fa-phone"></i> <?= sanitize($doctor['phone'] ?? 'Not set') ?></p>
                        <p><i class="fa fa-briefcase-medical"></i> <?= (int)$doctor['experience_years'] ?> years experience</p>
                        <p><i class="fa fa-money-bill-wave"></i> ৳<?= number_format($doctor['consultation_fee'], 0) ?> per visit</p>
                        <p>
                            <i class="fa fa-circle" style="color:<?= $doctor['is_approved'] ? '#22c55e' : '#f59e0b' ?>"></i>
                            <?= $doctor['is_approved'] ? 'Approved & Active' : 'Pending Approval' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-edit"></i> Edit Profile</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= BASE_URL ?>/doctor/update-profile" enctype="multipart/form-data" class="auth-form">

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="full_name" class="form-input"
                                    value="<?= sanitize($doctor['full_name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-input"
                                    value="<?= sanitize($doctor['phone'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Specialization</label>
                                <select name="specialization" class="form-input form-select">
                                    <?php
                                    $specs = ['Cardiology','Neurology','Pediatrics','Orthopedics','Dermatology',
                                              'Gynecology','Ophthalmology','Dentistry','Psychiatry',
                                              'General Medicine','Surgery','ENT','Urology','Oncology','Other'];
                                    foreach ($specs as $sp): ?>
                                    <option value="<?= $sp ?>" <?= $doctor['specialization'] === $sp ? 'selected' : '' ?>><?= $sp ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Experience (years)</label>
                                <input type="number" name="experience_years" class="form-input" min="0"
                                    value="<?= (int)$doctor['experience_years'] ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Qualification</label>
                                <input type="text" name="qualification" class="form-input"
                                    value="<?= sanitize($doctor['qualification'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label>Consultation Fee (৳)</label>
                                <input type="number" name="consultation_fee" class="form-input" min="0"
                                    value="<?= (float)$doctor['consultation_fee'] ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Bio / About</label>
                            <textarea name="bio" class="form-input form-textarea" rows="3"><?= sanitize($doctor['bio'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Profile Photo</label>
                            <input type="file" name="profile_image" class="form-input" accept="image/*">
                            <small class="form-hint">Max 2MB. JPG, PNG, WEBP only.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save"></i> Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

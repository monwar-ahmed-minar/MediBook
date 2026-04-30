<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials"><?= strtoupper(substr($user['full_name'], 0, 2)) ?></div>
            <div class="sidebar-user-info">
                <strong><?= sanitize($user['full_name']) ?></strong>
                <span>Patient</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/patient/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/appointment/book" class="nav-item"><i class="fa fa-plus-circle"></i> Book Appointment</a>
            <a href="<?= BASE_URL ?>/patient/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> My Appointments</a>
            <a href="<?= BASE_URL ?>/patient/doctors" class="nav-item"><i class="fa fa-user-md"></i> Find Doctors</a>
            <a href="<?= BASE_URL ?>/patient/profile" class="nav-item active"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>My Profile</h1>
                <p class="subtitle">Manage your personal information</p>
            </div>
        </div>

        <div class="profile-grid">
            <!-- Profile Card -->
            <div class="card profile-card-left">
                <div class="card-body text-center">
                    <div class="profile-big-avatar">
                        <?php if (!empty($user['profile_image'])): ?>
                            <img src="<?= BASE_URL ?>/uploads/<?= sanitize($user['profile_image']) ?>" alt="Profile">
                        <?php else: ?>
                            <div class="avatar-large"><?= strtoupper(substr($user['full_name'], 0, 2)) ?></div>
                        <?php endif; ?>
                    </div>
                    <h2><?= sanitize($user['full_name']) ?></h2>
                    <span class="role-badge">Patient</span>
                    <div class="profile-meta">
                        <p><i class="fa fa-envelope"></i> <?= sanitize($user['email']) ?></p>
                        <p><i class="fa fa-phone"></i> <?= sanitize($user['phone'] ?? 'Not set') ?></p>
                        <p><i class="fa fa-calendar"></i> Member since <?= formatDate($user['created_at']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa fa-edit"></i> Edit Profile</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= BASE_URL ?>/patient/update-profile" enctype="multipart/form-data" class="auth-form">

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="full_name" class="form-input"
                                    value="<?= sanitize($user['full_name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-input"
                                    value="<?= sanitize($user['phone'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label>Gender</label>
                                <select name="gender" class="form-input form-select">
                                    <option value="">Select</option>
                                    <option value="male" <?= ($user['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Male</option>
                                    <option value="female" <?= ($user['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Female</option>
                                    <option value="other" <?= ($user['gender'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-input"
                                    value="<?= sanitize($user['date_of_birth'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-input form-textarea" rows="2"><?= sanitize($user['address'] ?? '') ?></textarea>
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

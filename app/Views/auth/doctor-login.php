<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | MediBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="auth-body">

<div class="auth-container auth-teal">
    <div class="auth-left">
        <div class="auth-brand">
            <a href="<?= BASE_URL ?>/" class="navbar-brand">
                <span class="brand-icon">⚕</span>
                <span class="brand-text">Medi<em>Book</em></span>
            </a>
        </div>
        <div class="auth-left-content">
            <h2>Doctor Portal</h2>
            <p>Sign in to manage your appointments, schedule, and patient records.</p>
            <ul class="auth-features">
                <li><i class="fa fa-check-circle"></i> View today's appointments</li>
                <li><i class="fa fa-check-circle"></i> Manage your weekly schedule</li>
                <li><i class="fa fa-check-circle"></i> Update appointment statuses</li>
            </ul>
        </div>
        <div class="auth-left-decoration">
            <div class="deco-circle deco-1"></div>
            <div class="deco-circle deco-2"></div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-box">
            <div class="doctor-badge"><i class="fa fa-user-md"></i> Doctor Access</div>
            <h1 class="auth-title">Doctor Sign In</h1>
            <p class="auth-subtitle">Sign in with your registered doctor credentials</p>

            <?php $error = getFlash('error'); if ($error): ?>
                <div class="alert alert-error"><i class="fa fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
            <?php endif; ?>
            <?php $success = getFlash('success'); if ($success): ?>
                <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= sanitize($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/doctor-login" class="auth-form">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-input"
                            placeholder="doctor@hospital.com" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="form-input"
                            placeholder="••••••••" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fa fa-eye" id="password-eye"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-full btn-lg">
                    <i class="fa fa-sign-in-alt"></i> Sign In as Doctor
                </button>
            </form>

            <div class="auth-divider"><span>or</span></div>
            <div class="auth-links">
                <p>New doctor? <a href="<?= BASE_URL ?>/auth/doctor-register">Register here</a></p>
                <p>Are you a patient? <a href="<?= BASE_URL ?>/auth/login">Patient Login →</a></p>
            </div>
            <div class="demo-creds">
                <p><strong>Demo Doctor Accounts:</strong></p>
                <p>sarah@hospital.com / password</p>
                <p>rahim@hospital.com / password</p>
            </div>
        </div>
    </div>
</div>
<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const eye = document.getElementById(id + '-eye');
    if (input.type === 'password') { input.type = 'text'; eye.classList.replace('fa-eye','fa-eye-slash'); }
    else { input.type = 'password'; eye.classList.replace('fa-eye-slash','fa-eye'); }
}
</script>
</body>
</html>

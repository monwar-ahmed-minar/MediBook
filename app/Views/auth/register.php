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

<div class="auth-container">
    <!-- Left Panel -->
    <div class="auth-left">
        <div class="auth-brand">
            <a href="<?= BASE_URL ?>/" class="navbar-brand">
                <span class="brand-icon">⚕</span>
                <span class="brand-text">Medi<em>Book</em></span>
            </a>
        </div>
        <div class="auth-left-content">
            <h2>Join MediBook</h2>
            <p>Create your free patient account and start booking appointments today.</p>
            <ul class="auth-features">
                <li><i class="fa fa-check-circle"></i> Free to register</li>
                <li><i class="fa fa-check-circle"></i> 100+ specialist doctors</li>
                <li><i class="fa fa-check-circle"></i> Instant booking confirmation</li>
                <li><i class="fa fa-check-circle"></i> Cancel anytime</li>
            </ul>
        </div>
        <div class="auth-left-decoration">
            <div class="deco-circle deco-1"></div>
            <div class="deco-circle deco-2"></div>
        </div>
    </div>

    <!-- Right Panel: Registration Form -->
    <div class="auth-right">
        <div class="auth-form-box">
            <h1 class="auth-title">Create Account</h1>
            <p class="auth-subtitle">Fill in the details below to get started</p>

            <?php $error = getFlash('error'); if ($error): ?>
                <div class="alert alert-error"><i class="fa fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/register" class="auth-form">

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="full_name">Full Name <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-user input-icon"></i>
                            <input type="text" id="full_name" name="full_name" class="form-input"
                                placeholder="John Doe" required autocomplete="name">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-phone input-icon"></i>
                            <input type="text" id="phone" name="phone" class="form-input"
                                placeholder="01XXXXXXXXX">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" id="email" name="email" class="form-input"
                            placeholder="your@email.com" required autocomplete="email">
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-venus-mars input-icon"></i>
                            <select id="gender" name="gender" class="form-input form-select">
                                <option value="">Select gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="date_of_birth">Date of Birth</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-calendar input-icon"></i>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-input">
                        </div>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-input"
                                placeholder="Min 6 characters" required minlength="6">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <i class="fa fa-eye" id="password-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-input"
                                placeholder="Repeat password" required>
                        </div>
                    </div>
                </div>

                <!-- Password strength indicator -->
                <div class="password-strength" id="passwordStrength" style="display:none;">
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <span class="strength-label" id="strengthLabel"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-full btn-lg" id="submitBtn">
                    <i class="fa fa-user-plus"></i> Create Account
                </button>
            </form>

            <div class="auth-links">
                <p>Already have an account? <a href="<?= BASE_URL ?>/auth/login">Sign in here</a></p>
                <p>Are you a doctor? <a href="<?= BASE_URL ?>/auth/doctor-register">Register as Doctor →</a></p>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    const eye = document.getElementById(id + '-eye');
    if (input.type === 'password') {
        input.type = 'text';
        eye.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        eye.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

// Password strength meter
document.getElementById('password').addEventListener('input', function() {
    const val = this.value;
    const box = document.getElementById('passwordStrength');
    const fill = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    if (!val) { box.style.display = 'none'; return; }
    box.style.display = 'flex';
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
        { pct: '20%', color: '#ef4444', text: 'Very Weak' },
        { pct: '40%', color: '#f97316', text: 'Weak' },
        { pct: '60%', color: '#eab308', text: 'Fair' },
        { pct: '80%', color: '#22c55e', text: 'Strong' },
        { pct: '100%', color: '#16a34a', text: 'Very Strong' },
    ];
    const lvl = levels[score - 1] || levels[0];
    fill.style.width = lvl.pct;
    fill.style.background = lvl.color;
    label.textContent = lvl.text;
    label.style.color = lvl.color;
});

// Confirm password match
document.getElementById('confirm_password').addEventListener('input', function() {
    const pass = document.getElementById('password').value;
    if (this.value && this.value !== pass) {
        this.style.borderColor = '#ef4444';
    } else {
        this.style.borderColor = '';
    }
});
</script>
</body>
</html>

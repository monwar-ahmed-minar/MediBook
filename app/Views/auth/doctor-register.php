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
            <h2>Join as a Doctor</h2>
            <p>Register your profile and start accepting patient appointments after admin approval.</p>
            <ul class="auth-features">
                <li><i class="fa fa-check-circle"></i> Set your own schedule</li>
                <li><i class="fa fa-check-circle"></i> Manage appointments easily</li>
                <li><i class="fa fa-check-circle"></i> Reach more patients</li>
                <li><i class="fa fa-check-circle"></i> Build your reputation</li>
            </ul>
        </div>
        <div class="auth-left-decoration">
            <div class="deco-circle deco-1"></div>
            <div class="deco-circle deco-2"></div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-box">
            <div class="doctor-badge"><i class="fa fa-user-md"></i> Doctor Registration</div>
            <h1 class="auth-title">Doctor Sign Up</h1>
            <p class="auth-subtitle">Your account will be reviewed by admin before activation</p>

            <?php $error = getFlash('error'); if ($error): ?>
                <div class="alert alert-error"><i class="fa fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/auth/doctor-register" class="auth-form">

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Full Name <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-user-md input-icon"></i>
                            <input type="text" name="full_name" class="form-input" placeholder="Dr. Full Name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-phone input-icon"></i>
                            <input type="text" name="phone" class="form-input" placeholder="01XXXXXXXXX">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Email Address <span class="required">*</span></label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-input" placeholder="doctor@email.com" required>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Specialization <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-stethoscope input-icon"></i>
                            <select name="specialization" class="form-input form-select" required>
                                <option value="">Select specialization</option>
                                <option>Cardiology</option>
                                <option>Neurology</option>
                                <option>Pediatrics</option>
                                <option>Orthopedics</option>
                                <option>Dermatology</option>
                                <option>Gynecology</option>
                                <option>Ophthalmology</option>
                                <option>Dentistry</option>
                                <option>Psychiatry</option>
                                <option>General Medicine</option>
                                <option>Surgery</option>
                                <option>ENT</option>
                                <option>Urology</option>
                                <option>Oncology</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Experience (years)</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-briefcase input-icon"></i>
                            <input type="number" name="experience_years" class="form-input" placeholder="5" min="0" max="60">
                        </div>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Qualification</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-graduation-cap input-icon"></i>
                            <input type="text" name="qualification" class="form-input" placeholder="MBBS, MD...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Consultation Fee (৳)</label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-money-bill input-icon"></i>
                            <input type="number" name="consultation_fee" class="form-input" placeholder="500" min="0">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Short Bio</label>
                    <textarea name="bio" class="form-input form-textarea" rows="3"
                        placeholder="Brief description about your expertise and experience..."></textarea>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-input"
                                placeholder="Min 6 characters" required minlength="6">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password <span class="required">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="fa fa-lock input-icon"></i>
                            <input type="password" name="confirm_password" class="form-input"
                                placeholder="Repeat password" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-full btn-lg">
                    <i class="fa fa-paper-plane"></i> Submit Registration
                </button>
            </form>

            <div class="auth-links">
                <p>Already registered? <a href="<?= BASE_URL ?>/auth/doctor-login">Sign in here</a></p>
                <p>Are you a patient? <a href="<?= BASE_URL ?>/auth/register">Patient Registration →</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>

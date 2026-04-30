<?php require_once __DIR__ . '/../partials/header.php'; ?>

<!-- ========================================================
     HOME / LANDING PAGE
     ======================================================== -->

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-bg-pattern"></div>
    <div class="container hero-inner">
        <div class="hero-text">
            <span class="hero-tag">🏥 Trusted Medical Care</span>
            <h1 class="hero-title">
                Your Health,<br>
                <em>Our Priority</em>
            </h1>
            <p class="hero-subtitle">
                Book appointments with specialist doctors in seconds. 
                Fast, simple, and reliable healthcare scheduling.
            </p>
            <div class="hero-actions">
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-primary btn-lg">
                    <i class="fa fa-user-plus"></i> Book an Appointment
                </a>
                <a href="<?= BASE_URL ?>/patient/doctors" class="btn btn-outline btn-lg">
                    <i class="fa fa-search"></i> Find Doctors
                </a>
            </div>
            
            <!-- Quick stats -->
            <div class="hero-stats">
                <div class="stat">
                    <strong><?= count($doctors) ?>+</strong>
                    <span>Doctors</span>
                </div>
                <div class="stat">
                    <strong><?= count($specializations) ?>+</strong>
                    <span>Specialties</span>
                </div>
                <div class="stat">
                    <strong>24/7</strong>
                    <span>Support</span>
                </div>
            </div>
        </div>
        
        <div class="hero-image">
            <!-- Decorative medical card floating UI -->
            <div class="medical-card-demo">
                <div class="demo-card card-top">
                    <div class="demo-avatar">👨‍⚕️</div>
                    <div>
                        <div class="demo-name">Dr. Sarah Johnson</div>
                        <div class="demo-spec">Cardiologist</div>
                    </div>
                    <div class="demo-badge available">Available</div>
                </div>
                <div class="demo-time-slots">
                    <div class="demo-slot active">9:00 AM</div>
                    <div class="demo-slot">9:30 AM</div>
                    <div class="demo-slot booked">10:00 AM</div>
                    <div class="demo-slot active">10:30 AM</div>
                </div>
                <div class="demo-confirm-btn">Confirm Booking →</div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section how-it-works">
    <div class="container">
        <div class="section-header">
            <h2>How It Works</h2>
            <p>Book your appointment in 3 simple steps</p>
        </div>
        
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">01</div>
                <div class="step-icon">🔍</div>
                <h3>Find a Doctor</h3>
                <p>Browse our list of qualified specialist doctors by specialty or name.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card">
                <div class="step-number">02</div>
                <div class="step-icon">📅</div>
                <h3>Pick a Time</h3>
                <p>Choose a date and available time slot that suits your schedule.</p>
            </div>
            <div class="step-arrow">→</div>
            <div class="step-card">
                <div class="step-number">03</div>
                <div class="step-icon">✅</div>
                <h3>Confirm & Visit</h3>
                <p>Get confirmation and visit the doctor at your scheduled time.</p>
            </div>
        </div>
    </div>
</section>

<!-- DOCTORS SECTION -->
<?php if (!empty($doctors)): ?>
<section class="section doctors-section">
    <div class="container">
        <div class="section-header">
            <h2>Our Specialist Doctors</h2>
            <p>Meet our team of experienced healthcare professionals</p>
        </div>
        
        <div class="doctors-grid">
            <?php foreach (array_slice($doctors, 0, 6) as $doctor): ?>
            <div class="doctor-card">
                <div class="doctor-avatar">
                    <?php if (!empty($doctor['profile_image'])): ?>
                        <img src="<?= BASE_URL ?>/uploads/<?= sanitize($doctor['profile_image']) ?>" alt="<?= sanitize($doctor['full_name']) ?>">
                    <?php else: ?>
                        <div class="avatar-placeholder">👨‍⚕️</div>
                    <?php endif; ?>
                </div>
                <div class="doctor-info">
                    <h3>Dr. <?= sanitize($doctor['full_name']) ?></h3>
                    <span class="specialization-badge"><?= sanitize($doctor['specialization']) ?></span>
                    <p class="doctor-qual"><?= sanitize($doctor['qualification'] ?? '') ?></p>
                    <div class="doctor-meta">
                        <span><i class="fa fa-briefcase-medical"></i> <?= (int)$doctor['experience_years'] ?> years</span>
                        <span><i class="fa fa-money-bill-wave"></i> ৳<?= number_format($doctor['consultation_fee'], 0) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>/appointment/book?doctor_id=<?= $doctor['id'] ?>" class="btn btn-primary btn-sm btn-full">
                        Book Appointment
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="center-action">
            <a href="<?= BASE_URL ?>/patient/doctors" class="btn btn-outline">
                View All Doctors <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- SPECIALIZATIONS -->
<?php if (!empty($specializations)): ?>
<section class="section specializations-section">
    <div class="container">
        <div class="section-header">
            <h2>Browse by Specialty</h2>
            <p>Find doctors by their area of expertise</p>
        </div>
        
        <div class="spec-grid">
            <?php 
            $specIcons = [
                'Cardiology' => '❤️', 'Neurology' => '🧠', 'Pediatrics' => '👶',
                'Orthopedics' => '🦴', 'Dentistry' => '🦷', 'Dermatology' => '🧬',
                'General' => '🏥', 'Ophthalmology' => '👁️', 'Gynecology' => '🌸',
            ];
            foreach ($specializations as $spec): 
                $icon = $specIcons[$spec['specialization']] ?? '⚕️';
            ?>
            <a href="<?= BASE_URL ?>/patient/doctors?specialization=<?= urlencode($spec['specialization']) ?>" class="spec-card">
                <span class="spec-icon"><?= $icon ?></span>
                <span class="spec-name"><?= sanitize($spec['specialization']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CALL TO ACTION -->
<section class="section cta-section">
    <div class="container">
        <div class="cta-box">
            <h2>Ready to Book Your Appointment?</h2>
            <p>Join thousands of patients who trust MediBook for their healthcare needs.</p>
            <div class="cta-actions">
                <a href="<?= BASE_URL ?>/auth/register" class="btn btn-white btn-lg">
                    <i class="fa fa-user-plus"></i> Register as Patient
                </a>
                <a href="<?= BASE_URL ?>/auth/doctor-register" class="btn btn-outline-white btn-lg">
                    <i class="fa fa-user-md"></i> Join as Doctor
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

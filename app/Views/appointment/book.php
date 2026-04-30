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
            <a href="<?= BASE_URL ?>/appointment/book" class="nav-item active"><i class="fa fa-plus-circle"></i> Book Appointment</a>
            <a href="<?= BASE_URL ?>/patient/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> My Appointments</a>
            <a href="<?= BASE_URL ?>/patient/doctors" class="nav-item"><i class="fa fa-user-md"></i> Find Doctors</a>
            <a href="<?= BASE_URL ?>/patient/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>Book an Appointment</h1>
                <p class="subtitle">Choose a doctor, select a date and time slot</p>
            </div>
        </div>

        <!-- BOOKING STEPS INDICATOR -->
        <div class="booking-steps">
            <div class="booking-step active" id="step-indicator-1">
                <div class="step-circle">1</div>
                <span>Choose Doctor</span>
            </div>
            <div class="step-connector"></div>
            <div class="booking-step" id="step-indicator-2">
                <div class="step-circle">2</div>
                <span>Pick Date & Time</span>
            </div>
            <div class="step-connector"></div>
            <div class="booking-step" id="step-indicator-3">
                <div class="step-circle">3</div>
                <span>Confirm</span>
            </div>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/appointment/book" id="bookingForm">

            <!-- STEP 1: Choose Doctor -->
            <div class="booking-step-content" id="step1">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fa fa-user-md"></i> Step 1: Select a Doctor</h3>
                    </div>
                    <div class="card-body">
                        <!-- Filter by Specialization -->
                        <div class="form-group">
                            <label>Filter by Specialization</label>
                            <div class="spec-filter-row">
                                <button type="button" class="spec-filter-btn active" data-spec="">All</button>
                                <?php foreach ($specializations as $spec): ?>
                                <button type="button" class="spec-filter-btn"
                                    data-spec="<?= sanitize($spec['specialization']) ?>">
                                    <?= sanitize($spec['specialization']) ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Doctor Cards Grid -->
                        <div class="doctors-select-grid" id="doctorsList">
                            <?php foreach ($doctors as $doc): ?>
                            <div class="doctor-select-card <?= (!empty($selectedDoctor) && $selectedDoctor['id'] == $doc['id']) ? 'selected' : '' ?>"
                                 data-doctor-id="<?= $doc['id'] ?>"
                                 data-spec="<?= sanitize($doc['specialization']) ?>"
                                 onclick="selectDoctor(<?= $doc['id'] ?>, '<?= sanitize(addslashes($doc['full_name'])) ?>', '<?= sanitize($doc['specialization']) ?>', '<?= number_format($doc['consultation_fee'],0) ?>')">
                                <div class="doctor-select-avatar">👨‍⚕️</div>
                                <div class="doctor-select-info">
                                    <h4>Dr. <?= sanitize($doc['full_name']) ?></h4>
                                    <span class="specialization-badge"><?= sanitize($doc['specialization']) ?></span>
                                    <p><?= sanitize($doc['qualification'] ?? '') ?> &bull; <?= (int)$doc['experience_years'] ?> yrs exp</p>
                                    <strong class="fee-tag">৳<?= number_format($doc['consultation_fee'], 0) ?></strong>
                                </div>
                                <div class="select-checkmark"><i class="fa fa-check-circle"></i></div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <input type="hidden" name="doctor_id" id="doctorIdInput"
                               value="<?= !empty($selectedDoctor) ? $selectedDoctor['id'] : '' ?>">

                        <!-- Selected doctor summary bar -->
                        <div class="selected-doctor-bar" id="selectedDoctorBar" style="display:none;">
                            <i class="fa fa-user-md"></i>
                            <span id="selectedDoctorName"></span>
                            <span id="selectedDoctorSpec" class="badge badge-info"></span>
                            <span id="selectedDoctorFee" class="fee-highlight"></span>
                        </div>
                    </div>
                </div>

                <div class="step-nav">
                    <button type="button" class="btn btn-primary" onclick="goToStep2()" id="toStep2Btn" disabled>
                        Continue to Date & Time <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Date & Time -->
            <div class="booking-step-content" id="step2" style="display:none;">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fa fa-calendar-alt"></i> Step 2: Select Date & Time</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="appointment_date">Appointment Date <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fa fa-calendar input-icon"></i>
                                    <input type="date" id="appointment_date" name="appointment_date"
                                           class="form-input" required
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                                </div>
                                <small class="form-hint">Select a date (tomorrow onwards)</small>
                            </div>
                        </div>

                        <!-- Time Slots -->
                        <div class="form-group" id="timeSlotsSection" style="display:none;">
                            <label>Available Time Slots <span class="required">*</span></label>
                            <div id="timeSlotsContainer">
                                <div class="loading-slots">
                                    <i class="fa fa-spinner fa-spin"></i> Loading slots...
                                </div>
                            </div>
                            <input type="hidden" name="appointment_time" id="timeInput">
                        </div>

                        <div class="form-group" id="noSlotsMsg" style="display:none;">
                            <div class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i>
                                Doctor is not available on this day. Please choose another date.
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="symptoms">Describe Your Symptoms / Reason for Visit</label>
                            <textarea id="symptoms" name="symptoms" class="form-input form-textarea" rows="4"
                                placeholder="Please describe what you're experiencing, any pain, when it started..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="step-nav">
                    <button type="button" class="btn btn-outline" onclick="goToStep1()">
                        <i class="fa fa-arrow-left"></i> Back
                    </button>
                    <button type="button" class="btn btn-primary" onclick="goToStep3()" id="toStep3Btn" disabled>
                        Review Booking <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: Confirm -->
            <div class="booking-step-content" id="step3" style="display:none;">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fa fa-check-circle"></i> Step 3: Confirm Booking</h3>
                    </div>
                    <div class="card-body">
                        <div class="booking-summary">
                            <div class="summary-row">
                                <span><i class="fa fa-user-md"></i> Doctor</span>
                                <strong id="sum-doctor">—</strong>
                            </div>
                            <div class="summary-row">
                                <span><i class="fa fa-stethoscope"></i> Specialization</span>
                                <strong id="sum-spec">—</strong>
                            </div>
                            <div class="summary-row">
                                <span><i class="fa fa-calendar-day"></i> Date</span>
                                <strong id="sum-date">—</strong>
                            </div>
                            <div class="summary-row">
                                <span><i class="fa fa-clock"></i> Time</span>
                                <strong id="sum-time">—</strong>
                            </div>
                            <div class="summary-row">
                                <span><i class="fa fa-money-bill-wave"></i> Consultation Fee</span>
                                <strong id="sum-fee" class="fee-highlight">—</strong>
                            </div>
                            <div class="summary-row">
                                <span><i class="fa fa-notes-medical"></i> Symptoms</span>
                                <strong id="sum-symptoms">—</strong>
                            </div>
                        </div>

                        <div class="booking-note">
                            <i class="fa fa-info-circle"></i>
                            Your appointment will be <strong>pending</strong> until the doctor confirms it.
                            You'll be notified of any changes.
                        </div>
                    </div>
                </div>

                <div class="step-nav">
                    <button type="button" class="btn btn-outline" onclick="goToStep2()">
                        <i class="fa fa-arrow-left"></i> Back
                    </button>
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fa fa-calendar-check"></i> Confirm Appointment
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
// ─── STATE ───────────────────────────────────
let selectedDoctorId   = '<?= !empty($selectedDoctor) ? $selectedDoctor['id'] : '' ?>';
let selectedDoctorName = '<?= !empty($selectedDoctor) ? sanitize(addslashes($selectedDoctor['full_name'])) : '' ?>';
let selectedDoctorSpec = '<?= !empty($selectedDoctor) ? sanitize($selectedDoctor['specialization']) : '' ?>';
let selectedDoctorFee  = '<?= !empty($selectedDoctor) ? number_format($selectedDoctor['consultation_fee'],0) : '' ?>';
let selectedTime       = '';
let selectedTimeDisplay= '';
const BASE_URL = '<?= BASE_URL ?>';

// Init if a doctor was pre-selected via URL
if (selectedDoctorId) {
    document.getElementById('toStep2Btn').disabled = false;
    const card = document.querySelector(`[data-doctor-id="${selectedDoctorId}"]`);
    if (card) card.classList.add('selected');
    updateDoctorBar(selectedDoctorId, selectedDoctorName, selectedDoctorSpec, selectedDoctorFee);
}

// ─── SELECT DOCTOR ────────────────────────────
function selectDoctor(id, name, spec, fee) {
    selectedDoctorId   = id;
    selectedDoctorName = name;
    selectedDoctorSpec = spec;
    selectedDoctorFee  = fee;
    document.getElementById('doctorIdInput').value = id;
    document.querySelectorAll('.doctor-select-card').forEach(c => c.classList.remove('selected'));
    document.querySelector(`[data-doctor-id="${id}"]`).classList.add('selected');
    document.getElementById('toStep2Btn').disabled = false;
    updateDoctorBar(id, name, spec, fee);
}

function updateDoctorBar(id, name, spec, fee) {
    const bar = document.getElementById('selectedDoctorBar');
    document.getElementById('selectedDoctorName').textContent = 'Dr. ' + name;
    document.getElementById('selectedDoctorSpec').textContent = spec;
    document.getElementById('selectedDoctorFee').textContent = '৳' + fee;
    bar.style.display = 'flex';
}

// ─── SPECIALTY FILTER ─────────────────────────
document.querySelectorAll('.spec-filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.spec-filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const spec = this.dataset.spec;
        document.querySelectorAll('.doctor-select-card').forEach(card => {
            card.style.display = (!spec || card.dataset.spec === spec) ? '' : 'none';
        });
    });
});

// ─── DATE CHANGE: LOAD SLOTS ──────────────────
document.getElementById('appointment_date').addEventListener('change', function() {
    const date = this.value;
    if (!date || !selectedDoctorId) return;
    loadTimeSlots(selectedDoctorId, date);
});

function loadTimeSlots(doctorId, date) {
    const container = document.getElementById('timeSlotsContainer');
    const section   = document.getElementById('timeSlotsSection');
    const noMsg     = document.getElementById('noSlotsMsg');
    section.style.display = 'block';
    noMsg.style.display = 'none';
    container.innerHTML = '<div class="loading-slots"><i class="fa fa-spinner fa-spin"></i> Loading available slots...</div>';
    selectedTime = '';
    document.getElementById('timeInput').value = '';
    document.getElementById('toStep3Btn').disabled = true;

    fetch(`${BASE_URL}/appointment/get-slots?doctor_id=${doctorId}&date=${date}`)
        .then(r => {
            if (!r.ok) throw new Error('Server error: ' + r.status);
            return r.json();
        })
        .then(data => {
            if (!data.slots || data.slots.length === 0) {
                section.style.display = 'none';
                noMsg.style.display = 'block';
                // Show any message from server if present
                if (data.message) {
                    noMsg.querySelector('.alert').innerHTML =
                        '<i class="fa fa-exclamation-triangle"></i> ' + data.message;
                }
                return;
            }
            let html = '<div class="time-slots-grid">';
            data.slots.forEach(slot => {
                const cls = slot.available ? 'time-slot available' : 'time-slot booked';
                const dis = slot.available ? '' : 'disabled';
                html += `<button type="button" class="${cls}" ${dis}
                    onclick="selectTime('${slot.time}', '${slot.display}', this)">
                    ${slot.display}
                    ${!slot.available ? '<small>Booked</small>' : ''}
                </button>`;
            });
            html += '</div>';
            container.innerHTML = html;
        })
        .catch(err => {
            section.style.display = 'block';
            container.innerHTML = '<div class="alert alert-error"><i class="fa fa-exclamation-circle"></i> Failed to load time slots. Please refresh and try again. (' + err.message + ')</div>';
        });
}

function selectTime(time, display, btn) {
    document.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
    btn.classList.add('selected');
    selectedTime = time;
    selectedTimeDisplay = display;
    document.getElementById('timeInput').value = time;
    document.getElementById('toStep3Btn').disabled = false;
}

// ─── STEP NAVIGATION ─────────────────────────
function goToStep1() {
    document.getElementById('step1').style.display = '';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step3').style.display = 'none';
    setStepActive(1);
}
function goToStep2() {
    if (!selectedDoctorId) { alert('Please select a doctor.'); return; }
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = '';
    document.getElementById('step3').style.display = 'none';
    setStepActive(2);
    // Auto-load slots if a date is already selected when navigating to step 2
    const dateVal = document.getElementById('appointment_date').value;
    if (dateVal && selectedDoctorId) {
        loadTimeSlots(selectedDoctorId, dateVal);
    }
}
function goToStep3() {
    if (!selectedTime) { alert('Please select a time slot.'); return; }
    // Populate summary
    document.getElementById('sum-doctor').textContent = 'Dr. ' + selectedDoctorName;
    document.getElementById('sum-spec').textContent   = selectedDoctorSpec;
    document.getElementById('sum-date').textContent   = document.getElementById('appointment_date').value;
    document.getElementById('sum-time').textContent   = selectedTimeDisplay;
    document.getElementById('sum-fee').textContent    = '৳' + selectedDoctorFee;
    document.getElementById('sum-symptoms').textContent = document.getElementById('symptoms').value || 'Not specified';
    document.getElementById('step1').style.display = 'none';
    document.getElementById('step2').style.display = 'none';
    document.getElementById('step3').style.display = '';
    setStepActive(3);
}
function setStepActive(n) {
    for (let i = 1; i <= 3; i++) {
        const el = document.getElementById('step-indicator-' + i);
        el.classList.toggle('active', i === n);
        el.classList.toggle('done', i < n);
    }
}
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
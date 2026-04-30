<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="dashboard-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-profile">
            <div class="avatar-initials"><?= strtoupper(substr($_SESSION['doctor_name'] ?? 'D', 0, 2)) ?></div>
            <div class="sidebar-user-info">
                <strong>Dr. <?= sanitize($_SESSION['doctor_name'] ?? '') ?></strong>
                <span><?= sanitize($_SESSION['doctor_spec'] ?? '') ?></span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/doctor/dashboard" class="nav-item"><i class="fa fa-th-large"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/doctor/appointments" class="nav-item"><i class="fa fa-calendar-check"></i> Appointments</a>
            <a href="<?= BASE_URL ?>/doctor/schedule" class="nav-item active"><i class="fa fa-clock"></i> My Schedule</a>
            <a href="<?= BASE_URL ?>/doctor/profile" class="nav-item"><i class="fa fa-user-cog"></i> My Profile</a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>/auth/doctor-logout" class="nav-item nav-logout"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <div class="dashboard-main">
        <div class="dashboard-header">
            <div>
                <h1>My Weekly Schedule</h1>
                <p class="subtitle">Set which days and times you are available for appointments</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3><i class="fa fa-clock"></i> Availability Settings</h3>
                <button type="button" class="btn btn-sm btn-outline" onclick="addDay()">
                    <i class="fa fa-plus"></i> Add Day
                </button>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= BASE_URL ?>/doctor/save-schedule" id="scheduleForm">

                    <div id="scheduleRows">
                        <?php
                        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                        // Build existing schedule keyed by day
                        $existingByDay = [];
                        foreach ($schedule as $s) {
                            $existingByDay[$s['day_of_week']] = $s;
                        }

                        if (empty($schedule)):
                            // Show one blank row if no schedule set yet
                        ?>
                        <div class="schedule-row" id="row-0">
                            <div class="schedule-row-inner">
                                <div class="form-group">
                                    <label>Day</label>
                                    <select name="day[]" class="form-input form-select" required>
                                        <option value="">Select Day</option>
                                        <?php foreach ($days as $d): ?>
                                        <option value="<?= $d ?>"><?= $d ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" name="start[]" class="form-input" value="09:00" required>
                                </div>
                                <div class="form-group">
                                    <label>End Time</label>
                                    <input type="time" name="end[]" class="form-input" value="17:00" required>
                                </div>
                                <div class="form-group">
                                    <label>Slot (mins)</label>
                                    <select name="duration[]" class="form-input form-select">
                                        <option value="15">15 min</option>
                                        <option value="20">20 min</option>
                                        <option value="30" selected>30 min</option>
                                        <option value="45">45 min</option>
                                        <option value="60">60 min</option>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-sm btn-danger remove-row" onclick="removeRow(this)">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php else: ?>
                        <?php foreach ($schedule as $i => $s): ?>
                        <div class="schedule-row" id="row-<?= $i ?>">
                            <div class="schedule-row-inner">
                                <div class="form-group">
                                    <label>Day</label>
                                    <select name="day[]" class="form-input form-select" required>
                                        <option value="">Select Day</option>
                                        <?php foreach ($days as $d): ?>
                                        <option value="<?= $d ?>" <?= $s['day_of_week'] === $d ? 'selected' : '' ?>><?= $d ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Start Time</label>
                                    <input type="time" name="start[]" class="form-input" value="<?= substr($s['start_time'],0,5) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>End Time</label>
                                    <input type="time" name="end[]" class="form-input" value="<?= substr($s['end_time'],0,5) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Slot (mins)</label>
                                    <select name="duration[]" class="form-input form-select">
                                        <?php foreach ([15,20,30,45,60] as $dur): ?>
                                        <option value="<?= $dur ?>" <?= (int)$s['slot_duration'] === $dur ? 'selected' : '' ?>><?= $dur ?> min</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <button type="button" class="btn btn-sm btn-danger remove-row" onclick="removeRow(this)">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fa fa-save"></i> Save Schedule
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Preview -->
        <?php if (!empty($schedule)): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h3><i class="fa fa-eye"></i> Current Schedule Preview</h3>
            </div>
            <div class="card-body">
                <div class="schedule-preview-grid">
                    <?php foreach ($schedule as $s): ?>
                    <div class="schedule-preview-card">
                        <div class="schedule-day"><?= $s['day_of_week'] ?></div>
                        <div class="schedule-time">
                            <?= formatTime($s['start_time']) ?> – <?= formatTime($s['end_time']) ?>
                        </div>
                        <div class="schedule-slot"><?= $s['slot_duration'] ?> min slots</div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
let rowCount = <?= max(count($schedule), 1) ?>;
const days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];

function addDay() {
    const container = document.getElementById('scheduleRows');
    const row = document.createElement('div');
    row.className = 'schedule-row';
    row.id = 'row-' + rowCount;
    row.innerHTML = `
        <div class="schedule-row-inner">
            <div class="form-group">
                <label>Day</label>
                <select name="day[]" class="form-input form-select" required>
                    <option value="">Select Day</option>
                    ${days.map(d => `<option value="${d}">${d}</option>`).join('')}
                </select>
            </div>
            <div class="form-group">
                <label>Start Time</label>
                <input type="time" name="start[]" class="form-input" value="09:00" required>
            </div>
            <div class="form-group">
                <label>End Time</label>
                <input type="time" name="end[]" class="form-input" value="17:00" required>
            </div>
            <div class="form-group">
                <label>Slot (mins)</label>
                <select name="duration[]" class="form-input form-select">
                    <option value="15">15 min</option>
                    <option value="20">20 min</option>
                    <option value="30" selected>30 min</option>
                    <option value="45">45 min</option>
                    <option value="60">60 min</option>
                </select>
            </div>
            <button type="button" class="btn btn-sm btn-danger remove-row" onclick="removeRow(this)">
                <i class="fa fa-trash"></i>
            </button>
        </div>`;
    container.appendChild(row);
    rowCount++;
}

function removeRow(btn) {
    const rows = document.querySelectorAll('.schedule-row');
    if (rows.length <= 1) { alert('You must keep at least one schedule row.'); return; }
    btn.closest('.schedule-row').remove();
}
</script>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>

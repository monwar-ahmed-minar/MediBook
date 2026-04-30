// ============================================================
// assets/js/main.js
// Global JavaScript for MediBook
// ============================================================

document.addEventListener('DOMContentLoaded', function () {

    // ── 1. MOBILE NAV TOGGLE ────────────────────────────────
    const navToggle = document.getElementById('navToggle');
    const navLinks  = document.getElementById('navLinks');

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', function () {
            navLinks.classList.toggle('open');
            navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
        });
    }

    // ── 2. SIDEBAR MOBILE TOGGLE ────────────────────────────
    const sidebar = document.getElementById('sidebar');
    if (navToggle && sidebar) {
        navToggle.addEventListener('click', function () {
            sidebar.classList.toggle('open');
        });
    }

    // ── 3. AUTO-CLOSE ALERTS after 5 seconds ────────────────
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity .5s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    // ── 4. CONFIRM DANGEROUS LINKS ──────────────────────────
    // Any link with data-confirm="Are you sure?" asks before following
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // ── 5. ACTIVE NAV LINK HIGHLIGHT ────────────────────────
    // Adds "active" style to whichever nav link matches current URL
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-nav .nav-item').forEach(function (link) {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

    // ── 6. TABLE SEARCH FILTER ──────────────────────────────
    // If there's an input with id="tableSearch", filter table rows
    const searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            document.querySelectorAll('.data-table tbody tr').forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // ── 7. CLOSE MODALS ON ESCAPE KEY ───────────────────────
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay').forEach(function (modal) {
                modal.style.display = 'none';
            });
        }
    });

    // ── 8. SMOOTH SCROLL for anchor links ───────────────────
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ── 9. FILE INPUT PREVIEW ───────────────────────────────
    // Shows a preview of the selected image before upload
    const fileInputs = document.querySelectorAll('input[type="file"][accept*="image"]');
    fileInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            // Check size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                alert('Image must be smaller than 2MB.');
                this.value = '';
                return;
            }

            // Show preview if a nearby img.preview exists
            const preview = this.parentElement.querySelector('img.preview') ||
                            this.closest('.form-group').querySelector('img.preview');
            if (preview) {
                const reader = new FileReader();
                reader.onload = function (e) { preview.src = e.target.result; };
                reader.readAsDataURL(file);
            }
        });
    });

    // ── 10. FORM VALIDATION FEEDBACK ────────────────────────
    // Highlights empty required fields on submit attempt
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;
            form.querySelectorAll('[required]').forEach(function (field) {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc2626';
                    valid = false;
                } else {
                    field.style.borderColor = '';
                }
            });
            if (!valid) {
                e.preventDefault();
                // Scroll to first invalid field
                const firstInvalid = form.querySelector('[required][style*="dc2626"]');
                if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        // Remove red border when user starts typing
        form.querySelectorAll('[required]').forEach(function (field) {
            field.addEventListener('input', function () {
                this.style.borderColor = '';
            });
        });
    });

    // ── 11. TOOLTIP on truncated text ───────────────────────
    // Elements with title="" already get native tooltips.
    // This adds a CSS class for custom styling if needed.
    document.querySelectorAll('[title]').forEach(function (el) {
        el.style.cursor = 'help';
    });

    // ── 12. STICKY SIDEBAR ACTIVE LINK ──────────────────────
    // Marks the correct sidebar item active based on URL
    const path = window.location.pathname;
    document.querySelectorAll('.sidebar-nav a').forEach(function(link) {
        const href = link.getAttribute('href');
        if (href && path.includes(href.split('/').pop()) && href !== '/') {
            // Don't double-add if already set in PHP
            if (!link.classList.contains('active')) {
                link.classList.add('active');
            }
        }
    });

});

// ── GLOBAL UTILITY FUNCTIONS ────────────────────────────────

/**
 * Show a loading spinner on a button during form submission
 * Usage: <button onclick="showLoading(this)">Submit</button>
 */
function showLoading(btn) {
    const original = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Please wait...';
    btn.disabled = true;
    // Restore after 10 seconds in case of network error
    setTimeout(function () {
        btn.innerHTML = original;
        btn.disabled = false;
    }, 10000);
}

/**
 * Copy text to clipboard
 * Usage: copyToClipboard('some text')
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function () {
        alert('Copied to clipboard!');
    });
}

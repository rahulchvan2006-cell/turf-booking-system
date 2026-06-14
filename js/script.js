// ============================================
// MULTI-SPORT TURF BOOKING SYSTEM
// Frontend JavaScript
// ============================================

// --- Theme Management ---
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('turfbook-theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('turfbook-theme', next);
            updateThemeIcon(next);
        });
    }

    // Mobile nav hamburger
    const hamburger = document.getElementById('navHamburger');
    const navLinks = document.getElementById('navLinks');
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => navLinks.classList.toggle('open'));
    }

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 400); }, 5000);
    });
});

function updateThemeIcon(theme) {
    const btn = document.getElementById('themeToggle');
    if (btn) btn.textContent = theme === 'dark' ? '☀️' : '🌙';
}

// --- Payment Method Toggle ---
function selectPaymentMethod(method) {
    document.querySelectorAll('.payment-method').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.payment-fields').forEach(el => el.classList.remove('active'));

    const methodBtn = document.querySelector(`[data-method="${method}"]`);
    const fields = document.getElementById(`${method}-fields`);
    if (methodBtn) methodBtn.classList.add('active');
    if (fields) fields.classList.add('active');

    const hiddenInput = document.getElementById('selected-method');
    if (hiddenInput) hiddenInput.value = method;
}

// --- Form Validation ---
function validateBookingForm() {
    const turf = document.getElementById('turf_id');
    const date = document.getElementById('booking_date');
    const start = document.getElementById('start_time');
    const end = document.getElementById('end_time');

    if (!turf.value || !date.value || !start.value || !end.value) {
        showAlert('Please fill in all fields', 'error');
        return false;
    }
    if (start.value >= end.value) {
        showAlert('End time must be after start time', 'error');
        return false;
    }
    // Prevent past dates
    const today = new Date().toISOString().split('T')[0];
    if (date.value < today) {
        showAlert('Cannot book a past date', 'error');
        return false;
    }
    return true;
}

function showAlert(message, type) {
    const existing = document.querySelector('.alert');
    if (existing) existing.remove();

    const div = document.createElement('div');
    div.className = `alert alert-${type}`;
    div.textContent = message;

    const form = document.querySelector('.form-card') || document.querySelector('.auth-card');
    if (form) form.insertBefore(div, form.firstChild);

    setTimeout(() => { div.style.opacity = '0'; setTimeout(() => div.remove(), 400); }, 5000);
}

// --- Calculate Total Amount ---
function calculateTotal() {
    const turfSelect = document.getElementById('turf_id');
    const start = document.getElementById('start_time');
    const end = document.getElementById('end_time');
    const totalDisplay = document.getElementById('total_amount_display');
    const totalInput = document.getElementById('total_amount');

    if (turfSelect && start && end && turfSelect.value && start.value && end.value) {
        const price = parseFloat(turfSelect.options[turfSelect.selectedIndex].dataset.price || 0);
        const startH = parseInt(start.value.split(':')[0]);
        const endH = parseInt(end.value.split(':')[0]);
        const hours = endH - startH;

        if (hours > 0) {
            const total = price * hours;
            if (totalDisplay) totalDisplay.textContent = `₹${total.toFixed(2)}`;
            if (totalInput) totalInput.value = total.toFixed(2);
        }
    }
}

// --- Staggered Card Animation ---
function animateCards() {
    document.querySelectorAll('.turf-card, .action-card, .stat-card').forEach((card, i) => {
        card.style.animationDelay = `${i * 0.1}s`;
    });
}
document.addEventListener('DOMContentLoaded', animateCards);

// Efek fokus pada input
document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.form-control');

    inputs.forEach(input => {
        // Efek saat input aktif
        input.addEventListener('focus', function () {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function () {
            if (this.value === '') {
                this.parentElement.classList.remove('focused');
            }
        });

        // Cek jika input sudah memiliki nilai (setelah refresh halaman)
        if (input.value !== '') {
            input.parentElement.classList.add('focused');
        }
    });

    // Auto-dismiss alerts setelah 5 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Mencegah scroll pada body
    document.body.style.overflow = 'hidden';

    // Fokus otomatis pada input username
    const usernameInput = document.getElementById('nama');
    if (usernameInput) {
        setTimeout(() => {
            usernameInput.focus();
        }, 400);
    }
});

// Handle resize untuk menjaga tinggi tetap 100vh
function adjustHeight() {
    const vh = window.innerHeight * 0.01;
    document.documentElement.style.setProperty('--vh', `${vh}px`);
}

window.addEventListener('resize', adjustHeight);
window.addEventListener('orientationchange', adjustHeight);
adjustHeight(); // Panggil sekali saat load
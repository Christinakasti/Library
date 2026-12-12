// Client-side validation για τη φόρμα εγγραφής
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('registerForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        var username = form.username.value.trim();
        var email = form.email.value.trim();
        var password = form.password.value;
        var code = form.registration_code.value.trim();
        var role = form.role.value;
        var valid = true;

        if (username.length < 3) {
            alert('Username must be at least 3 characters.');
            valid = false;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert('Invalid email format.');
            valid = false;
        }
        if (password.length < 8) {
            alert('Password must be at least 8 characters.');
            valid = false;
        }
        if (role === 'member' && code !== 'MEMB2026') {
            alert('Invalid member registration code.');
            valid = false;
        }
        if (role === 'librarian' && code !== 'LIBR2026') {
            alert('Invalid librarian registration code.');
            valid = false;
        }
        if (!valid) e.preventDefault();
    });
});

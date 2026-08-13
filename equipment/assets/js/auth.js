document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggle
    document.querySelectorAll('.toggle-password').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var input = this.closest('.input-group').querySelector('input');
            var icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // Register form validation
    var registerForm = document.getElementById('registerForm');
    if (registerForm) {
        var passwordField = document.getElementById('password');
        var confirmField = document.getElementById('confirm_password');
        var strengthEl = document.getElementById('passwordStrength');

        function checkPasswordStrength(value) {
            if (!strengthEl) return;
            strengthEl.classList.remove('weak', 'fair', 'strong');
            var text = strengthEl.querySelector('.password-strength-text');

            if (!value) {
                text.textContent = 'Enter a password';
                return;
            }

            var score = 0;
            if (value.length >= 6) score++;
            if (value.length >= 10) score++;
            if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
            if (/[0-9]/.test(value)) score++;
            if (/[^A-Za-z0-9]/.test(value)) score++;

            if (score <= 2) {
                strengthEl.classList.add('weak');
                text.textContent = 'Weak — add numbers or symbols';
            } else if (score <= 3) {
                strengthEl.classList.add('fair');
                text.textContent = 'Fair — almost there';
            } else {
                strengthEl.classList.add('strong');
                text.textContent = 'Strong password';
            }
        }

        if (passwordField) {
            passwordField.addEventListener('input', function() {
                checkPasswordStrength(this.value);
            });
        }

        registerForm.addEventListener('submit', function(e) {
            if (passwordField.value !== confirmField.value) {
                e.preventDefault();
                confirmField.setCustomValidity('Passwords do not match');
                confirmField.reportValidity();
            } else {
                confirmField.setCustomValidity('');
            }
        });

        confirmField.addEventListener('input', function() {
            if (this.value !== passwordField.value) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    }

    // Role selection highlight
    document.querySelectorAll('.role-option input').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.querySelectorAll('.role-option').forEach(function(opt) {
                opt.classList.remove('selected');
            });
            this.closest('.role-option').classList.add('selected');
        });
        if (radio.checked) {
            radio.closest('.role-option').classList.add('selected');
        }
    });
});

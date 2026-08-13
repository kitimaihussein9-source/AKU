<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . getDashboardUrl($_SESSION['role']));
    exit;
}

$error = '';
$formData = [
    'full_name' => '',
    'username' => '',
    'email' => '',
    'role' => 'student',
    'department' => 'ICT OFFICE',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'role' => $_POST['role'] ?? 'student',
        'department' => trim($_POST['department'] ?? 'ICT OFFICE'),
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? '',
    ];

    if (empty($_POST['terms'])) {
        $error = 'You must agree to the terms and conditions.';
    } else {
        $result = registerUser($formData);
        if ($result['success']) {
            header('Location: ' . BASE_URL . '/index.php?registered=1');
            exit;
        }
        $error = $result['message'];
    }
}

$authTitle = 'Register';
$authPage = 'register';
$authWide = true;
$departments = getDepartments();

include __DIR__ . '/includes/auth_header.php';
?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show auth-alert" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" action="" id="registerForm" class="auth-form" novalidate>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label required-label" for="full_name">Full Name</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                <input type="text" name="full_name" id="full_name" class="form-control"
                       placeholder="John Doe" value="<?= htmlspecialchars($formData['full_name']) ?>"
                       required autocomplete="name">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label required-label" for="reg_username">Username</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" id="reg_username" class="form-control"
                       placeholder="johndoe" value="<?= htmlspecialchars($formData['username']) ?>"
                       required minlength="3" pattern="[a-zA-Z0-9_]+"
                       title="Letters, numbers, and underscores only" autocomplete="username">
            </div>
            <div class="form-text">At least 3 characters, letters/numbers/underscores only.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label required-label" for="email">Email Address</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control"
                       placeholder="name@aku.ac.tz" value="<?= htmlspecialchars($formData['email']) ?>"
                       required autocomplete="email">
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label required-label" for="department">Department</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-building"></i></span>
                <select name="department" id="department" class="form-select" required>
                    <?php foreach ($departments as $dept): ?>
                    <option value="<?= htmlspecialchars($dept) ?>" <?= $formData['department'] === $dept ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dept) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="col-12">
            <label class="form-label required-label">Register As</label>
            <div class="role-selector">
                <label class="role-option">
                    <input type="radio" name="role" value="student" <?= $formData['role'] === 'student' ? 'checked' : '' ?>>
                    <div class="role-box">
                        <div class="role-icon"><i class="fas fa-user-graduate"></i></div>
                        <div class="role-text">
                            <span>Student</span>
                            <small>Request equipment for study and research</small>
                        </div>
                        <div class="role-check"><i class="fas fa-check-circle"></i></div>
                    </div>
                </label>
                <label class="role-option">
                    <input type="radio" name="role" value="lecturer" <?= $formData['role'] === 'lecturer' ? 'checked' : '' ?>>
                    <div class="role-box">
                        <div class="role-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <div class="role-text">
                            <span>Lecturer</span>
                            <small>Request equipment for teaching activities</small>
                        </div>
                        <div class="role-check"><i class="fas fa-check-circle"></i></div>
                    </div>
                </label>
            </div>
            <p class="form-note">
                <i class="fas fa-info-circle"></i>
                Admin and IT Coordinator accounts are created by system administrators only.
            </p>
        </div>

        <div class="col-md-6">
            <label class="form-label required-label" for="password">Password</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control"
                       placeholder="Minimum 6 characters" required minlength="6" autocomplete="new-password">
                <button type="button" class="btn btn-toggle-password toggle-password" tabindex="-1" aria-label="Show password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <div class="password-strength" id="passwordStrength">
                <div class="password-strength-bar"><span></span></div>
                <span class="password-strength-text">Enter a password</span>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label required-label" for="confirm_password">Confirm Password</label>
            <div class="input-group auth-input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control"
                       placeholder="Re-enter password" required minlength="6" autocomplete="new-password">
                <button type="button" class="btn btn-toggle-password toggle-password" tabindex="-1" aria-label="Show password">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="col-12">
            <label class="terms-check">
                <input type="checkbox" id="terms" name="terms" value="1" required>
                <span>I agree to the university equipment usage policy and terms of service</span>
            </label>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-aku btn-auth-submit">
                <span>Create Account</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</form>

<?php include __DIR__ . '/includes/auth_footer.php'; ?>

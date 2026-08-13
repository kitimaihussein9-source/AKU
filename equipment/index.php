<?php
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: ' . getDashboardUrl($_SESSION['role']));
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $user = loginUser($username, $password);
        if ($user) {
            if (!empty($_POST['remember'])) {
                setcookie('aku_remember_user', $username, time() + (86400 * 30), BASE_URL . '/');
            } else {
                setcookie('aku_remember_user', '', time() - 3600, BASE_URL . '/');
            }
            header('Location: ' . getDashboardUrl($user['role']));
            exit;
        } else {
            $error = 'Invalid username or password. Please try again.';
        }
    }
}

if (isset($_GET['error']) && $_GET['error'] === 'access_denied') {
    $error = 'Access denied. You do not have permission to view that page.';
}

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $success = 'Registration successful! Please sign in with your new account.';
}

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $success = 'You have been signed out successfully.';
}

$authTitle = 'Login';
$authPage = 'login';
include __DIR__ . '/includes/auth_header.php';
?>

<?php if ($success): ?>
<div class="alert alert-success alert-dismissible fade show auth-alert" role="alert">
    <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show auth-alert" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<form method="POST" action="" id="loginForm" class="auth-form" novalidate>
    <div class="form-floating-group">
        <label class="form-label" for="username">Username</label>
        <div class="input-group auth-input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" name="username" id="username" class="form-control"
                   placeholder="Enter your username"
                   value="<?= htmlspecialchars($_POST['username'] ?? $_COOKIE['aku_remember_user'] ?? '') ?>"
                   required autofocus autocomplete="username">
        </div>
    </div>

    <div class="form-floating-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-group auth-input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" id="password" class="form-control"
                   placeholder="Enter your password" required autocomplete="current-password">
            <button type="button" class="btn btn-toggle-password toggle-password" tabindex="-1" aria-label="Show password">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>

    <div class="auth-form-options">
        <div class="form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember"
                   <?= isset($_COOKIE['aku_remember_user']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="remember">Remember me</label>
        </div>
    </div>

    <button type="submit" class="btn btn-aku btn-auth-submit">
        <span>Sign In</span>
        <i class="fas fa-arrow-right"></i>
    </button>
</form>

<?php include __DIR__ . '/includes/auth_footer.php'; ?>

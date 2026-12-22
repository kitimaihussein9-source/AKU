<?php
$user = getCurrentUser();
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    if (isset($_POST['update_profile'])) {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $department = trim($_POST['department'] ?? '');
        if (!$fullName) {
            $message = 'Full name is required.';
            $messageType = 'danger';
        } elseif ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $messageType = 'danger';
        } else {
            try {
                $db->prepare('UPDATE users SET full_name = ?, email = ?, department = ? WHERE id = ?')
                   ->execute([$fullName, $email ?: null, $department, $_SESSION['user_id']]);
                $_SESSION['full_name'] = $fullName;
                $message = 'Profile updated successfully.';
                $messageType = 'success';
                $user = getCurrentUser();
            } catch (PDOException $e) {
                $message = 'That email address is already in use.';
                $messageType = 'danger';
            }
        }
    }
    if (isset($_POST['change_password'])) {
        $current = $_POST['current_password'] ?? '';
        $newPass = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (password_verify($current, $user['password']) && $newPass === $confirm && strlen($newPass) >= 6) {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $db->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hash, $_SESSION['user_id']]);
            $message = 'Password changed successfully.';
            $messageType = 'success';
        } else {
            $message = 'Password change failed. Check current password and ensure new passwords match (min 6 chars).';
            $messageType = 'danger';
        }
    }
}
?>

<?php if ($message): ?>
<div class="alert alert-<?= $messageType ?> alert-dismissible fade show"><?= htmlspecialchars($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-md-6">
        <div class="page-section">
            <div class="section-header green"><span><i class="fas fa-user me-2"></i> Profile Information</span></div>
            <div class="section-body">
                <form method="POST">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="mb-3"><label class="form-label">Username</label><input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled></div>
                    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']) ?>" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Department</label><input type="text" name="department" class="form-control" value="<?= htmlspecialchars($user['department'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Role</label><input type="text" class="form-control" value="<?= getRoleLabel($user['role']) ?>" disabled></div>
                    <button type="submit" class="btn btn-aku">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="page-section">
            <div class="section-header blue"><span><i class="fas fa-lock me-2"></i> Change Password</span></div>
            <div class="section-body">
                <form method="POST">
                    <input type="hidden" name="change_password" value="1">
                    <div class="mb-3"><label class="form-label">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">New Password</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
                    <div class="mb-3"><label class="form-label">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" required></div>
                    <button type="submit" class="btn btn-primary">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

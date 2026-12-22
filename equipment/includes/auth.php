<?php
require_once __DIR__ . '/db.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

function requireRole($roles) {
    requireLogin();
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    if (!in_array($_SESSION['role'], $roles, true)) {
        header('Location: ' . BASE_URL . '/index.php?error=access_denied');
        exit;
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function loginUser($username, $password) {
    $db = getDB();
    $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        logAudit($user['id'], 'User login', 'Logged in as ' . $user['username']);
        return $user;
    }
    return false;
}

function registerUser($data) {
    $db = getDB();

    $username = trim($data['username'] ?? '');
    $password = $data['password'] ?? '';
    $confirmPassword = $data['confirm_password'] ?? '';
    $fullName = trim($data['full_name'] ?? '');
    $email = trim($data['email'] ?? '');
    $role = $data['role'] ?? 'student';
    $department = trim($data['department'] ?? 'ICT OFFICE');

    $allowedRoles = ['student', 'lecturer'];
    if (!in_array($role, $allowedRoles)) {
        return ['success' => false, 'message' => 'Invalid role selected.'];
    }

    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'Please fill in all required fields.'];
    }

    if (strlen($username) < 3) {
        return ['success' => false, 'message' => 'Username must be at least 3 characters.'];
    }

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return ['success' => false, 'message' => 'Username may only contain letters, numbers, and underscores.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Please enter a valid email address.'];
    }

    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters.'];
    }

    if ($password !== $confirmPassword) {
        return ['success' => false, 'message' => 'Passwords do not match.'];
    }

    $check = $db->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
    $check->execute([$username, $email]);
    if ($check->fetch()) {
        return ['success' => false, 'message' => 'Username or email already exists.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (username, password, full_name, email, role, department) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$username, $hash, $fullName, $email, $role, $department]);

    $userId = $db->lastInsertId();
    logAudit($userId, 'User registered', "New $role account: $username");

    $admins = $db->query("SELECT id FROM users WHERE role = 'admin'")->fetchAll();
    foreach ($admins as $admin) {
        createNotification($admin['id'], 'New User Registration', "$fullName ($username) registered as " . getRoleLabel($role) . '.');
    }

    return ['success' => true, 'message' => 'Registration successful! You can now log in.'];
}

function getDepartments() {
    return [
        'ICT OFFICE',
        'COMPUTER SCIENCE',
        'MEDICINE',
        'NURSING',
        'PUBLIC HEALTH',
        'EDUCATION',
        'ADMINISTRATION',
        'LIBRARY',
        'FINANCE',
        'HUMAN RESOURCES'
    ];
}

function logoutUser() {
    if (isLoggedIn()) {
        logAudit($_SESSION['user_id'], 'User logout', 'Logged out');
    }
    session_destroy();
    header('Location: ' . BASE_URL . '/index.php?logout=1');
    exit;
}

function logAudit($userId, $action, $details = '') {
    $db = getDB();
    $stmt = $db->prepare('INSERT INTO audit_log (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
}

function createNotification($userId, $title, $message) {
    $db = getDB();
    $stmt = $db->prepare('INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)');
    $stmt->execute([$userId, $title, $message]);
}

function getDashboardUrl($role) {
    switch ($role) {
        case 'admin': return BASE_URL . '/admin/admin_dashboard.php';
        case 'student': return BASE_URL . '/student/dashboard.php';
        case 'lecturer': return BASE_URL . '/lecturer/dashboard.php';
        case 'it_coordinator': return BASE_URL . '/it_coordinator/dashboard.php';
        default: return BASE_URL . '/index.php';
    }
}

function getRoleLabel($role) {
    $labels = [
        'admin' => 'Admin',
        'student' => 'Student',
        'lecturer' => 'Lecturer',
        'it_coordinator' => 'IT Coordinator'
    ];
    return $labels[$role] ?? ucfirst($role);
}

function getEquipmentStats() {
    $db = getDB();
    $stats = [];
    $stats['total'] = $db->query("SELECT COUNT(*) FROM equipment")->fetchColumn();
    $stats['issued'] = $db->query("SELECT COUNT(*) FROM equipment WHERE status = 'issued'")->fetchColumn();
    $stats['available'] = $db->query("SELECT COUNT(*) FROM equipment WHERE status = 'available'")->fetchColumn();
    $stats['lost'] = $db->query("SELECT COUNT(*) FROM equipment WHERE status = 'lost'")->fetchColumn();
    $stats['under_repair'] = $db->query("SELECT COUNT(*) FROM equipment WHERE status = 'under_repair'")->fetchColumn();
    return $stats;
}

function getStatusBadge($status) {
    $badges = [
        'available' => '<span class="badge bg-success">Available</span>',
        'issued' => '<span class="badge bg-warning text-dark">Issued</span>',
        'lost' => '<span class="badge bg-danger">Lost</span>',
        'under_repair' => '<span class="badge bg-info">Under Repair</span>',
        'pending' => '<span class="badge bg-warning text-dark">Pending</span>',
        'approved' => '<span class="badge bg-success">Approved</span>',
        'rejected' => '<span class="badge bg-danger">Rejected</span>',
        'returned' => '<span class="badge bg-secondary">Returned</span>',
        'scheduled' => '<span class="badge bg-info">Scheduled</span>',
        'in_progress' => '<span class="badge bg-warning text-dark">In Progress</span>',
        'completed' => '<span class="badge bg-success">Completed</span>',
        'active' => '<span class="badge bg-success">Active</span>',
        'expired' => '<span class="badge bg-danger">Expired</span>',
        'revoked' => '<span class="badge bg-secondary">Revoked</span>',
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

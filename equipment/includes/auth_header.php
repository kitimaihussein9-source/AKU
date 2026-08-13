<?php
$authTitle = $authTitle ?? 'Login';
$authPage = $authPage ?? 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($authTitle) ?> - AKU Equipment Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="auth-body">
<div class="auth-shell">
    <aside class="auth-brand-panel">
        <div class="auth-brand-content">
            <div class="auth-brand-logo">
                <img src="<?= BASE_URL ?>/assets/images/aku_logo.png" alt="AKU Logo">
            </div>
            <h1>Aga Khan University</h1>
            <p class="auth-brand-tagline">Equipment Management System</p>
            <ul class="auth-features">
                <li><i class="fas fa-laptop"></i> Browse & request university equipment</li>
                <li><i class="fas fa-clipboard-check"></i> Track approvals and returns</li>
                <li><i class="fas fa-bell"></i> Real-time notifications</li>
                <li><i class="fas fa-shield-alt"></i> Secure role-based access</li>
            </ul>
        </div>
        <div class="auth-brand-footer">
            <span>&copy; <?= date('Y') ?> Aga Khan University</span>
        </div>
    </aside>

    <main class="auth-form-panel">
        <div class="auth-card <?= !empty($authWide) ? 'auth-card-wide' : '' ?>">
            <div class="auth-card-header">
                <?php if ($authPage === 'login'): ?>
                    <span class="auth-badge"><i class="fas fa-sign-in-alt"></i> Welcome back</span>
                    <h2>Sign in to your account</h2>
                    <p>Enter your credentials to access the equipment portal.</p>
                <?php else: ?>
                    <span class="auth-badge"><i class="fas fa-user-plus"></i> Join the portal</span>
                    <h2>Create your account</h2>
                    <p>Register as a student or lecturer to request equipment.</p>
                <?php endif; ?>
            </div>

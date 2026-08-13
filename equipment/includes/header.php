<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - AKU Equipment Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="top-header">
            <h2><?= htmlspecialchars($pageTitle) ?></h2>
            <div class="user-info">
                <div class="user-text">
                    <div class="welcome">Welcome, <?= htmlspecialchars($user['username']) ?></div>
                    <div class="role"><?= getRoleLabel($user['role']) ?></div>
                </div>
                <div class="avatar">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </div>
        <div class="content-area">

<?php
/**
 * AKU Equipment Management System - Setup Script
 * Run once: http://localhost/equipment/setup.php
 */
require_once __DIR__ . '/includes/config.php';

$messages = [];
$success = false;

try {
    $pdo = new PDO('mysql:host=' . DB_HOST, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if (!empty($statement) && stripos($statement, '--') !== 0) {
            $pdo->exec($statement);
        }
    }

    $messages[] = 'Database created successfully!';
    $messages[] = 'Tables and sample data imported.';
    $success = true;
} catch (PDOException $e) {
    $messages[] = 'Error: ' . $e->getMessage();
    $messages[] = 'Make sure MySQL is running and credentials in includes/config.php are correct.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup - AKU Equipment Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="logo">
            <img src="<?= BASE_URL ?>/assets/images/aku_logo.png" alt="AKU">
            <h4>System Setup</h4>
        </div>
        <?php foreach ($messages as $msg): ?>
        <div class="alert alert-<?= $success ? 'success' : 'danger' ?>"><?= htmlspecialchars($msg) ?></div>
        <?php endforeach; ?>
        <?php if ($success): ?>
        <a href="<?= BASE_URL ?>/index.php" class="btn btn-aku w-100">Go to Login</a>
        <?php else: ?>
        <p class="text-muted text-center">Fix the error above and refresh this page.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$role = $_SESSION['role'] ?? 'admin';

$navItems = [
    'admin' => [
        ['icon' => 'fa-home', 'label' => 'Home', 'url' => BASE_URL . '/admin/admin_dashboard.php', 'page' => 'admin_dashboard'],
        ['icon' => 'fa-desktop', 'label' => 'Equipment', 'url' => BASE_URL . '/admin/equipment.php', 'page' => 'equipment'],
        ['icon' => 'fa-wrench', 'label' => 'Maintenance', 'url' => BASE_URL . '/admin/maintenance.php', 'page' => 'maintenance'],
        ['icon' => 'fa-key', 'label' => 'Software', 'url' => BASE_URL . '/admin/software.php', 'page' => 'software'],
        ['icon' => 'fa-file-alt', 'label' => 'Reports', 'url' => BASE_URL . '/admin/reports.php', 'page' => 'reports'],
        ['icon' => 'fa-clipboard-list', 'label' => 'Audit Log', 'url' => BASE_URL . '/admin/audit_log.php', 'page' => 'audit_log'],
        ['icon' => 'fa-exchange-alt', 'label' => 'Issues/Returns', 'url' => BASE_URL . '/admin/issues_returns.php', 'page' => 'issues_returns'],
        ['icon' => 'fa-search', 'label' => 'Lost Items', 'url' => BASE_URL . '/admin/lost_items.php', 'page' => 'lost_items'],
        ['icon' => 'fa-bell', 'label' => 'Notifications', 'url' => BASE_URL . '/admin/notifications.php', 'page' => 'notifications'],
        ['icon' => 'fa-user', 'label' => 'My Account', 'url' => BASE_URL . '/admin/my_account.php', 'page' => 'my_account'],
    ],
    'student' => [
        ['icon' => 'fa-home', 'label' => 'Home', 'url' => BASE_URL . '/student/dashboard.php', 'page' => 'dashboard'],
        ['icon' => 'fa-desktop', 'label' => 'Browse Equipment', 'url' => BASE_URL . '/student/equipment.php', 'page' => 'equipment'],
        ['icon' => 'fa-hand-paper', 'label' => 'My Requests', 'url' => BASE_URL . '/student/requests.php', 'page' => 'requests'],
        ['icon' => 'fa-bell', 'label' => 'Notifications', 'url' => BASE_URL . '/student/notifications.php', 'page' => 'notifications'],
        ['icon' => 'fa-user', 'label' => 'My Account', 'url' => BASE_URL . '/student/my_account.php', 'page' => 'my_account'],
    ],
    'lecturer' => [
        ['icon' => 'fa-home', 'label' => 'Home', 'url' => BASE_URL . '/lecturer/dashboard.php', 'page' => 'dashboard'],
        ['icon' => 'fa-desktop', 'label' => 'Browse Equipment', 'url' => BASE_URL . '/lecturer/equipment.php', 'page' => 'equipment'],
        ['icon' => 'fa-hand-paper', 'label' => 'My Requests', 'url' => BASE_URL . '/lecturer/requests.php', 'page' => 'requests'],
        ['icon' => 'fa-bell', 'label' => 'Notifications', 'url' => BASE_URL . '/lecturer/notifications.php', 'page' => 'notifications'],
        ['icon' => 'fa-user', 'label' => 'My Account', 'url' => BASE_URL . '/lecturer/my_account.php', 'page' => 'my_account'],
    ],
    'it_coordinator' => [
        ['icon' => 'fa-home', 'label' => 'Home', 'url' => BASE_URL . '/it_coordinator/dashboard.php', 'page' => 'dashboard'],
        ['icon' => 'fa-desktop', 'label' => 'Equipment', 'url' => BASE_URL . '/it_coordinator/equipment.php', 'page' => 'equipment'],
        ['icon' => 'fa-wrench', 'label' => 'Maintenance', 'url' => BASE_URL . '/it_coordinator/maintenance.php', 'page' => 'maintenance'],
        ['icon' => 'fa-exchange-alt', 'label' => 'Issues/Returns', 'url' => BASE_URL . '/it_coordinator/issues_returns.php', 'page' => 'issues_returns'],
        ['icon' => 'fa-search', 'label' => 'Lost Items', 'url' => BASE_URL . '/it_coordinator/lost_items.php', 'page' => 'lost_items'],
        ['icon' => 'fa-bell', 'label' => 'Notifications', 'url' => BASE_URL . '/it_coordinator/notifications.php', 'page' => 'notifications'],
        ['icon' => 'fa-user', 'label' => 'My Account', 'url' => BASE_URL . '/it_coordinator/my_account.php', 'page' => 'my_account'],
    ],
];

$items = $navItems[$role] ?? $navItems['admin'];

// Get unread notification count
$db = getDB();
$notifStmt = $db->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0');
$notifStmt->execute([$_SESSION['user_id']]);
$unreadCount = $notifStmt->fetchColumn();
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <img src="<?= BASE_URL ?>/assets/images/aku_logo.png" alt="AKU Logo">
        <h5>Aga Khan University</h5>
    </div>
    <ul class="sidebar-nav">
        <?php foreach ($items as $item): ?>
        <li>
            <a href="<?= $item['url'] ?>" class="<?= ($currentPage === $item['page']) ? 'active' : '' ?>">
                <i class="fas <?= $item['icon'] ?>"></i>
                <?= $item['label'] ?>
                <?php if ($item['page'] === 'notifications' && $unreadCount > 0): ?>
                    <span class="notif-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </li>
        <?php endforeach; ?>
        <li>
            <a href="<?= BASE_URL ?>/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>

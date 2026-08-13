<?php
$db = getDB();

if (isset($_GET['mark_read'])) {
    $db->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?')
       ->execute([intval($_GET['mark_read']), $_SESSION['user_id']]);
    header('Location: notifications.php');
    exit;
}

if (isset($_GET['mark_all'])) {
    $db->prepare('UPDATE notifications SET is_read = 1 WHERE user_id = ?')->execute([$_SESSION['user_id']]);
    header('Location: notifications.php');
    exit;
}

$notifications = $db->prepare('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC');
$notifications->execute([$_SESSION['user_id']]);
$notifs = $notifications->fetchAll();
?>

<div class="page-section">
    <div class="section-header blue">
        <span><i class="fas fa-bell me-2"></i> Notifications</span>
        <?php if (count(array_filter($notifs, fn($n) => !$n['is_read']))): ?>
        <a href="?mark_all=1" class="badge-count text-decoration-none">Mark all read</a>
        <?php endif; ?>
    </div>
    <div class="section-body">
        <?php if (empty($notifs)): ?>
        <p class="text-center text-muted py-4">No notifications.</p>
        <?php else: ?>
        <div class="list-group">
            <?php foreach ($notifs as $n): ?>
            <div class="list-group-item <?= !$n['is_read'] ? 'list-group-item-primary' : '' ?>">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="mb-1"><?= htmlspecialchars($n['title']) ?></h6>
                        <p class="mb-1"><?= htmlspecialchars($n['message']) ?></p>
                        <small class="text-muted"><?= date('Y-m-d H:i', strtotime($n['created_at'])) ?></small>
                    </div>
                    <?php if (!$n['is_read']): ?>
                    <a href="?mark_read=<?= $n['id'] ?>" class="btn btn-sm btn-outline-primary">Mark read</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

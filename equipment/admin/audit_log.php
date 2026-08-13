<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();
$pageTitle = 'Audit Log';

$logs = $db->query("SELECT al.*, u.username, u.full_name FROM audit_log al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.created_at DESC LIMIT 100")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-section">
    <div class="section-header dark"><span><i class="fas fa-clipboard-list me-2"></i> Audit Log</span></div>
    <div class="section-body">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead><tr><th>Date/Time</th><th>User</th><th>Action</th><th>Details</th><th>IP Address</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?= date('Y-m-d H:i:s', strtotime($log['created_at'])) ?></td>
                        <td><?= htmlspecialchars($log['full_name'] ?? $log['username'] ?? 'System') ?></td>
                        <td><?= htmlspecialchars($log['action']) ?></td>
                        <td><?= htmlspecialchars($log['details']) ?></td>
                        <td><code><?= htmlspecialchars($log['ip_address']) ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($logs)): ?><tr><td colspan="5" class="text-center text-muted">No audit logs.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

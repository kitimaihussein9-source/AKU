<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('lecturer');

$db = getDB();
$pageTitle = 'My Requests';

$requests = $db->prepare("SELECT er.*, e.name as equipment_name, e.serial_number, e.type
    FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id
    WHERE er.user_id = ? ORDER BY er.requested_at DESC");
$requests->execute([$_SESSION['user_id']]);
$myRequests = $requests->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-section">
    <div class="section-header blue">
        <span><i class="fas fa-hand-paper me-2"></i> My Equipment Requests</span>
    </div>
    <div class="section-body">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr><th>Equipment</th><th>Serial</th><th>Type</th><th>Requested On</th><th>Status</th><th>Comment</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($myRequests)): ?>
                    <tr><td colspan="7" class="text-center text-muted">No requests found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($myRequests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['equipment_name']) ?></td>
                        <td><?= htmlspecialchars($req['serial_number']) ?></td>
                        <td><?= htmlspecialchars($req['type']) ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                        <td><?= getStatusBadge($req['status']) ?></td>
                        <td>
                            <?= htmlspecialchars($req['comment'] ?? '') ?>
                            <?php if ($req['admin_reply']): ?>
                            <br><small class="text-muted">[Admin]: <?= htmlspecialchars($req['admin_reply']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($req['status'] === 'approved'): ?>
                            <button class="btn btn-sm btn-outline-primary" onclick="returnEquipment(<?= $req['id'] ?>)">Return Equipment</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

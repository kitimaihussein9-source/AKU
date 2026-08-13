<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'it_coordinator']);

$db = getDB();
$pageTitle = 'Issues / Returns';

$requests = $db->query("SELECT er.*, e.name as equipment_name, e.serial_number, u.full_name as user_name
    FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id JOIN users u ON er.user_id = u.id
    ORDER BY er.requested_at DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-section">
    <div class="section-header blue"><span><i class="fas fa-exchange-alt me-2"></i> Equipment Issues & Returns</span></div>
    <div class="section-body">
        <table class="table table-custom table-hover">
            <thead><tr><th>Equipment</th><th>Serial</th><th>User</th><th>Requested</th><th>Processed</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req['equipment_name']) ?></td>
                    <td><?= htmlspecialchars($req['serial_number']) ?></td>
                    <td><?= htmlspecialchars($req['user_name']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                    <td><?= $req['processed_at'] ? date('Y-m-d H:i', strtotime($req['processed_at'])) : '-' ?></td>
                    <td><?= getStatusBadge($req['status']) ?></td>
                    <td>
                        <?php if ($req['status'] === 'pending'): ?>
                        <button class="btn btn-sm btn-success" onclick="approveRequest(<?= $req['id'] ?>)">Approve</button>
                        <button class="btn btn-sm btn-danger" onclick="rejectRequest(<?= $req['id'] ?>)">Reject</button>
                        <?php elseif ($req['status'] === 'approved'): ?>
                        <button class="btn btn-sm btn-outline-primary" onclick="returnEquipment(<?= $req['id'] ?>)">Mark Returned</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="markLost(null, <?= $req['id'] ?>)">Mark Lost</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

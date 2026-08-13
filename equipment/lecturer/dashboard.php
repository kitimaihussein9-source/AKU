<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('lecturer');

$db = getDB();
$pageTitle = 'Lecturer Dashboard';
$stats = getEquipmentStats();

$myRequests = $db->prepare("SELECT er.*, e.name as equipment_name FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id WHERE er.user_id = ? ORDER BY er.requested_at DESC LIMIT 5");
$myRequests->execute([$_SESSION['user_id']]);
$requests = $myRequests->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-boxes"></i></div>
            <div class="stat-info"><h3><?= $stats['total'] ?></h3><p>Total Equipment</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check"></i></div>
            <div class="stat-info"><h3><?= $stats['available'] ?></h3><p>Available</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-hand-paper"></i></div>
            <div class="stat-info"><h3><?= count($requests) ?></h3><p>My Requests</p></div>
        </div>
    </div>
</div>

<div class="page-section">
    <div class="section-header blue"><span>My Recent Requests</span></div>
    <div class="section-body">
        <table class="table table-custom">
            <thead><tr><th>Equipment</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req['equipment_name']) ?></td>
                    <td><?= date('Y-m-d', strtotime($req['requested_at'])) ?></td>
                    <td><?= getStatusBadge($req['status']) ?></td>
                    <td><?php if ($req['status'] === 'approved'): ?><button class="btn btn-sm btn-outline-primary" onclick="returnEquipment(<?= $req['id'] ?>)">Return</button><?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($requests)): ?><tr><td colspan="4" class="text-center text-muted">No requests yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

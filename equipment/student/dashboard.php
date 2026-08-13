<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('student');

$db = getDB();
$pageTitle = 'Student Dashboard';
$stats = getEquipmentStats();

$myRequests = $db->prepare("SELECT er.*, e.name as equipment_name, e.serial_number
    FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id
    WHERE er.user_id = ? ORDER BY er.requested_at DESC LIMIT 5");
$myRequests->execute([$_SESSION['user_id']]);
$requests = $myRequests->fetchAll();

$available = $db->query("SELECT COUNT(*) FROM equipment WHERE status = 'available'")->fetchColumn();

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
            <div class="stat-info"><h3><?= $available ?></h3><p>Available</p></div>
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
    <div class="section-header blue">
        <span><i class="fas fa-list me-2"></i> My Recent Requests</span>
    </div>
    <div class="section-body">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr><th>Equipment</th><th>Serial</th><th>Requested On</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                    <tr><td colspan="5" class="text-center text-muted">No requests yet. <a href="equipment.php">Browse equipment</a> to make a request.</td></tr>
                    <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['equipment_name']) ?></td>
                        <td><?= htmlspecialchars($req['serial_number']) ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                        <td><?= getStatusBadge($req['status']) ?></td>
                        <td>
                            <?php if ($req['status'] === 'approved'): ?>
                            <button class="btn btn-sm btn-outline-primary" onclick="returnEquipment(<?= $req['id'] ?>)">Return</button>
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

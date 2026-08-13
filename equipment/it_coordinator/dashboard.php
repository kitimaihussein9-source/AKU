<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('it_coordinator');

$db = getDB();
$pageTitle = 'IT Coordinator Dashboard';
$stats = getEquipmentStats();

$pendingRequests = $db->query("SELECT COUNT(*) FROM equipment_requests WHERE status = 'pending'")->fetchColumn();
$activeMaintenance = $db->query("SELECT COUNT(*) FROM maintenance WHERE status != 'completed'")->fetchColumn();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-boxes"></i></div>
            <div class="stat-info"><h3><?= $stats['total'] ?></h3><p>Total Equipment</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
            <div class="stat-info"><h3><?= $pendingRequests ?></h3><p>Pending Requests</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-tools"></i></div>
            <div class="stat-info"><h3><?= $activeMaintenance ?></h3><p>Active Maintenance</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/it_coordinator/lost_items.php" class="stat-card stat-card-link">
            <div class="stat-icon red"><i class="fas fa-times"></i></div>
            <div class="stat-info"><h3><?= $stats['lost'] ?></h3><p>Lost</p></div>
        </a>
    </div>
</div>

<div class="page-section">
    <div class="section-header blue"><span>Pending Equipment Requests</span></div>
    <div class="section-body">
        <?php
        $requests = $db->query("SELECT er.*, e.name as equipment_name, e.serial_number, u.full_name as user_name
            FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id JOIN users u ON er.user_id = u.id
            WHERE er.status = 'pending' ORDER BY er.requested_at DESC LIMIT 10")->fetchAll();
        ?>
        <table class="table table-custom">
            <thead><tr><th>Equipment</th><th>User</th><th>Date</th><th>Comment</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($requests as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req['equipment_name']) ?> (<?= htmlspecialchars($req['serial_number']) ?>)</td>
                    <td><?= htmlspecialchars($req['user_name']) ?></td>
                    <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                    <td><?= htmlspecialchars($req['comment'] ?? '') ?></td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="approveRequest(<?= $req['id'] ?>)">Approve</button>
                        <button class="btn btn-sm btn-danger" onclick="rejectRequest(<?= $req['id'] ?>)">Reject</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($requests)): ?><tr><td colspan="5" class="text-center text-muted">No pending requests.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

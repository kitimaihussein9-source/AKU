<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();
$pageTitle = 'Reports';
$stats = getEquipmentStats();

$deptReport = $db->query("SELECT department, COUNT(*) as count, SUM(value) as total_value FROM equipment GROUP BY department")->fetchAll();
$statusReport = $db->query("SELECT status, COUNT(*) as count FROM equipment GROUP BY status")->fetchAll();
$requestReport = $db->query("SELECT status, COUNT(*) as count FROM equipment_requests GROUP BY status")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-boxes"></i></div><div class="stat-info"><h3><?= $stats['total'] ?></h3><p>Total Equipment</p></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-arrow-up"></i></div><div class="stat-info"><h3><?= $stats['issued'] ?></h3><p>Issued</p></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-check"></i></div><div class="stat-info"><h3><?= $stats['available'] ?></h3><p>Available</p></div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-tools"></i></div><div class="stat-info"><h3><?= $stats['under_repair'] ?></h3><p>Under Repair</p></div></div></div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="page-section">
            <div class="section-header dark"><span>Equipment by Department</span></div>
            <div class="section-body">
                <table class="table table-custom">
                    <thead><tr><th>Department</th><th>Count</th><th>Total Value</th></tr></thead>
                    <tbody>
                        <?php foreach ($deptReport as $r): ?>
                        <tr><td><?= htmlspecialchars($r['department']) ?></td><td><?= $r['count'] ?></td><td>$<?= number_format($r['total_value'], 2) ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="page-section">
            <div class="section-header blue"><span>Equipment by Status</span></div>
            <div class="section-body">
                <table class="table table-custom">
                    <thead><tr><th>Status</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($statusReport as $r): ?>
                        <tr><td><?= getStatusBadge($r['status']) ?></td><td><?= $r['count'] ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="page-section">
            <div class="section-header green"><span>Request Summary</span></div>
            <div class="section-body">
                <table class="table table-custom">
                    <thead><tr><th>Status</th><th>Count</th></tr></thead>
                    <tbody>
                        <?php foreach ($requestReport as $r): ?>
                        <tr><td><?= getStatusBadge($r['status']) ?></td><td><?= $r['count'] ?></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

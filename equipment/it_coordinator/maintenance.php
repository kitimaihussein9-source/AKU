<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'it_coordinator']);

$db = getDB();
$pageTitle = 'Maintenance';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_maintenance'])) {
    $stmt = $db->prepare('INSERT INTO maintenance (equipment_id, description, reported_by, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([intval($_POST['equipment_id']), trim($_POST['description']), $_SESSION['user_id'], 'scheduled']);
    $db->prepare('UPDATE equipment SET status = ? WHERE id = ?')->execute(['under_repair', intval($_POST['equipment_id'])]);
    logAudit($_SESSION['user_id'], 'Maintenance scheduled', trim($_POST['description']));
    header('Location: maintenance.php?added=1');
    exit;
}

$maintenance = $db->query("SELECT m.*, e.name as equipment_name, u.full_name as reporter
    FROM maintenance m JOIN equipment e ON m.equipment_id = e.id JOIN users u ON m.reported_by = u.id
    ORDER BY m.created_at DESC")->fetchAll();
$equipmentList = $db->query("SELECT id, name, serial_number FROM equipment ORDER BY name")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-section">
    <div class="section-header green"><span><i class="fas fa-wrench me-2"></i> Schedule Maintenance</span></div>
    <div class="section-body">
        <form method="POST" class="row g-3">
            <input type="hidden" name="add_maintenance" value="1">
            <div class="col-md-4">
                <label class="form-label">Equipment</label>
                <select name="equipment_id" class="form-select" required>
                    <option value="">Select equipment...</option>
                    <?php foreach ($equipmentList as $eq): ?>
                    <option value="<?= $eq['id'] ?>"><?= htmlspecialchars($eq['name']) ?> (<?= htmlspecialchars($eq['serial_number']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" required placeholder="Describe the issue...">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-aku w-100">Schedule</button>
            </div>
        </form>
    </div>
</div>

<div class="page-section">
    <div class="section-header blue"><span>Maintenance Records</span></div>
    <div class="section-body">
        <table class="table table-custom">
            <thead><tr><th>Equipment</th><th>Description</th><th>Reported By</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
                <?php foreach ($maintenance as $m): ?>
                <tr>
                    <td><?= htmlspecialchars($m['equipment_name']) ?></td>
                    <td><?= htmlspecialchars($m['description']) ?></td>
                    <td><?= htmlspecialchars($m['reporter']) ?></td>
                    <td><?= getStatusBadge($m['status']) ?></td>
                    <td><?= date('Y-m-d', strtotime($m['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($maintenance)): ?><tr><td colspan="5" class="text-center text-muted">No maintenance records.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

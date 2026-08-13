<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'it_coordinator']);

$db = getDB();
$pageTitle = 'Equipment Management';
$equipment = $db->query("SELECT * FROM equipment ORDER BY created_at DESC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
    $db->prepare('DELETE FROM equipment WHERE id = ?')->execute([$id]);
    logAudit($_SESSION['user_id'], 'Equipment deleted', "Deleted equipment ID $id");
    header('Location: equipment.php?deleted=1');
    exit;
}

include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['deleted'])): ?>
<div class="alert alert-success alert-dismissible fade show">Equipment deleted successfully.<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="page-section">
    <div class="section-header dark">
        <span><i class="fas fa-desktop me-2"></i> All Equipment</span>
        <span class="badge-count"><?= count($equipment) ?> items</span>
    </div>
    <div class="section-body">
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Serial</th><th>Type</th><th>Department</th><th>Location</th><th>Value</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($equipment as $eq): ?>
                    <tr>
                        <td><?= $eq['id'] ?></td>
                        <td><?= htmlspecialchars($eq['name']) ?></td>
                        <td><?= htmlspecialchars($eq['serial_number']) ?></td>
                        <td><?= htmlspecialchars($eq['type']) ?></td>
                        <td><?= htmlspecialchars($eq['department']) ?></td>
                        <td><?= htmlspecialchars($eq['location']) ?></td>
                        <td>$<?= number_format($eq['value'], 2) ?></td>
                        <td><?= getStatusBadge($eq['status']) ?></td>
                        <td>
                            <form method="POST" style="display:inline" onsubmit="return confirm('Delete this equipment?')">
                                <input type="hidden" name="delete_id" value="<?= $eq['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

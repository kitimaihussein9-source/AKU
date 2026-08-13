<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();
$pageTitle = 'Software Licenses';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_license'])) {
    $stmt = $db->prepare('INSERT INTO software_licenses (name, license_key, vendor, expiry_date, seats) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([
        trim($_POST['name']), trim($_POST['license_key']), trim($_POST['vendor']),
        $_POST['expiry_date'] ?: null, intval($_POST['seats'] ?? 1)
    ]);
    logAudit($_SESSION['user_id'], 'Software license added', trim($_POST['name']));
    header('Location: software.php?added=1');
    exit;
}

$licenses = $db->query("SELECT sl.*, u.full_name as assigned_name FROM software_licenses sl LEFT JOIN users u ON sl.assigned_to = u.id ORDER BY sl.created_at DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="page-section">
    <div class="section-header green"><span><i class="fas fa-key me-2"></i> Add Software License</span></div>
    <div class="section-body">
        <form method="POST" class="row g-3">
            <input type="hidden" name="add_license" value="1">
            <div class="col-md-3"><label class="form-label">Software Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">License Key</label><input type="text" name="license_key" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Vendor</label><input type="text" name="vendor" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">Expiry Date</label><input type="date" name="expiry_date" class="form-control"></div>
            <div class="col-md-1"><label class="form-label">Seats</label><input type="number" name="seats" class="form-control" value="1"></div>
            <div class="col-md-1 d-flex align-items-end"><button type="submit" class="btn btn-aku w-100">Add</button></div>
        </form>
    </div>
</div>

<div class="page-section">
    <div class="section-header blue"><span>Software Licenses</span></div>
    <div class="section-body">
        <table class="table table-custom">
            <thead><tr><th>Name</th><th>Vendor</th><th>License Key</th><th>Expiry</th><th>Seats</th><th>Assigned To</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($licenses as $l): ?>
                <tr>
                    <td><?= htmlspecialchars($l['name']) ?></td>
                    <td><?= htmlspecialchars($l['vendor']) ?></td>
                    <td><code><?= htmlspecialchars(substr($l['license_key'], 0, 20)) ?>...</code></td>
                    <td><?= $l['expiry_date'] ? date('Y-m-d', strtotime($l['expiry_date'])) : 'N/A' ?></td>
                    <td><?= $l['seats'] ?></td>
                    <td><?= htmlspecialchars($l['assigned_name'] ?? 'Unassigned') ?></td>
                    <td><?= getStatusBadge($l['status']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($licenses)): ?><tr><td colspan="7" class="text-center text-muted">No licenses registered.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

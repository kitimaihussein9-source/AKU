<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('admin');

$db = getDB();
$pageTitle = 'Admin Dashboard';

// Handle add equipment form
$message = '';
$messageType = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_equipment'])) {
    $name = trim($_POST['name'] ?? '');
    $serial = trim($_POST['serial_number'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $make_model = trim($_POST['make_model'] ?? '');
    $department = trim($_POST['department'] ?? 'ICT OFFICE');
    $location = trim($_POST['location'] ?? 'THIRD FLOOR');
    $value = floatval($_POST['value'] ?? 0);

    if ($name && $serial && $type) {
        try {
            $imagePath = null;
            if (!empty($_FILES['image']['name'])) {
                $upload = $_FILES['image'];
                $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($upload['tmp_name']);

                if ($upload['error'] !== UPLOAD_ERR_OK || $upload['size'] > 5 * 1024 * 1024 || !isset($allowedTypes[$mimeType])) {
                    throw new RuntimeException('Please upload a JPG, PNG, or WebP image smaller than 5 MB.');
                }

                if (!is_dir(UPLOAD_DIR)) {
                    mkdir(UPLOAD_DIR, 0755, true);
                }
                $filename = 'eq_' . bin2hex(random_bytes(8)) . '.' . $allowedTypes[$mimeType];
                if (!move_uploaded_file($upload['tmp_name'], UPLOAD_DIR . $filename)) {
                    throw new RuntimeException('The equipment image could not be uploaded.');
                }
                $imagePath = $filename;
            }
            $stmt = $db->prepare('INSERT INTO equipment (name, serial_number, type, make_model, department, location, value, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$name, $serial, $type, $make_model, $department, $location, $value, $imagePath]);
            logAudit($_SESSION['user_id'], 'Equipment added', "Added $name ($serial)");
            $message = 'Equipment added successfully!';
            $messageType = 'success';
        } catch (RuntimeException $e) {
            if (!empty($imagePath) && is_file(UPLOAD_DIR . $imagePath)) {
                unlink(UPLOAD_DIR . $imagePath);
            }
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        } catch (PDOException $e) {
            if (!empty($imagePath) && is_file(UPLOAD_DIR . $imagePath)) {
                unlink(UPLOAD_DIR . $imagePath);
            }
            $message = 'Error: Serial number may already exist.';
            $messageType = 'danger';
        }
    } else {
        $message = 'Please fill in all required fields.';
        $messageType = 'warning';
    }
}

// Filter requests
$statusFilter = $_GET['status'] ?? '';
$userFilter = $_GET['user'] ?? '';

$requestSql = "SELECT er.*, e.name as equipment_name, e.serial_number, u.full_name as user_name
               FROM equipment_requests er
               JOIN equipment e ON er.equipment_id = e.id
               JOIN users u ON er.user_id = u.id
               WHERE 1=1";
$params = [];
if ($statusFilter) {
    $requestSql .= " AND er.status = ?";
    $params[] = $statusFilter;
}
if ($userFilter) {
    $requestSql .= " AND er.user_id = ?";
    $params[] = $userFilter;
}
$requestSql .= " ORDER BY er.requested_at DESC";
$reqStmt = $db->prepare($requestSql);
$reqStmt->execute($params);
$requests = $reqStmt->fetchAll();

// Get all users for filter dropdown
$users = $db->query("SELECT id, full_name FROM users WHERE role != 'admin' ORDER BY full_name")->fetchAll();

// Stats
$stats = getEquipmentStats();

// Equipment gallery
$equipment = $db->query("SELECT * FROM equipment ORDER BY created_at DESC")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<?php if ($message): ?>
<div class="alert alert-<?= $messageType ?> alert-dismissible fade show alert-custom">
    <?= htmlspecialchars($message) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-boxes"></i></div>
            <div class="stat-info">
                <h3><?= $stats['total'] ?></h3>
                <p>Total Equipment</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-info">
                <h3><?= $stats['issued'] ?></h3>
                <p>Issued</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check"></i></div>
            <div class="stat-info">
                <h3><?= $stats['available'] ?></h3>
                <p>Available</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <a href="<?= BASE_URL ?>/admin/lost_items.php" class="stat-card stat-card-link">
            <div class="stat-icon red"><i class="fas fa-times"></i></div>
            <div class="stat-info">
                <h3><?= $stats['lost'] ?></h3>
                <p>Lost</p>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-tools"></i></div>
            <div class="stat-info">
                <h3><?= $stats['under_repair'] ?></h3>
                <p>Under Repair</p>
            </div>
        </div>
    </div>
</div>

<!-- Add Equipment -->
<div class="page-section">
    <div class="section-header green">
        <span><i class="fas fa-plus me-2"></i> Add Equipment</span>
    </div>
    <div class="section-body">
        <form method="POST" enctype="multipart/form-data" class="add-equipment-form">
            <input type="hidden" name="add_equipment" value="1">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label required">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Serial Number</label>
                    <input type="text" name="serial_number" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label required">Type</label>
                    <input type="text" name="type" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Make/Model</label>
                    <input type="text" name="make_model" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control" value="ICT OFFICE">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" value="THIRD FLOOR">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Value ($)</label>
                    <input type="number" name="value" class="form-control" step="0.01" value="0">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-aku w-100">
                        <i class="fas fa-plus me-1"></i> Add Equipment
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Manage Equipment Requests -->
<div class="page-section">
    <div class="section-header blue">
        <span><i class="fas fa-list me-2"></i> Manage Equipment Requests</span>
    </div>
    <div class="section-body">
        <form method="GET" class="filter-bar">
            <div class="form-group">
                <label>Filter by Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved</option>
                    <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    <option value="returned" <?= $statusFilter === 'returned' ? 'selected' : '' ?>>Returned</option>
                </select>
            </div>
            <div class="form-group">
                <label>Filter by User</label>
                <select name="user" class="form-select form-select-sm">
                    <option value="">All Users</option>
                    <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= $userFilter == $u['id'] ? 'selected' : '' ?>><?= htmlspecialchars($u['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary btn-sm">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Equipment</th>
                        <th>Serial</th>
                        <th>User</th>
                        <th>Requested On</th>
                        <th>Status</th>
                        <th>Comment</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                    <tr><td colspan="7" class="text-center text-muted">No requests found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($requests as $req): ?>
                    <tr>
                        <td><?= htmlspecialchars($req['equipment_name']) ?></td>
                        <td><?= htmlspecialchars($req['serial_number']) ?></td>
                        <td><?= htmlspecialchars($req['user_name']) ?></td>
                        <td><?= date('Y-m-d H:i', strtotime($req['requested_at'])) ?></td>
                        <td><?= getStatusBadge($req['status']) ?></td>
                        <td>
                            <?php if ($req['comment']): ?>
                                <?= htmlspecialchars($req['comment']) ?>
                            <?php endif; ?>
                            <?php if ($req['admin_reply']): ?>
                                <br><small class="text-muted">[Admin]: <?= htmlspecialchars($req['admin_reply']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($req['status'] === 'pending'): ?>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success btn-sm" onclick="approveRequest(<?= $req['id'] ?>)" title="Approve"><i class="fas fa-check"></i></button>
                                <button class="btn btn-danger btn-sm" onclick="rejectRequest(<?= $req['id'] ?>)" title="Reject"><i class="fas fa-times"></i></button>
                            </div>
                            <?php endif; ?>
                            <div class="comment-input-group mt-1">
                                <input type="text" id="comment-<?= $req['id'] ?>" class="form-control form-control-sm" placeholder="Add comment...">
                                <button class="btn btn-outline-primary btn-sm" onclick="submitComment(<?= $req['id'] ?>)"><i class="fas fa-comment"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Equipment Gallery -->
<div class="page-section">
    <div class="section-header dark">
        <span><i class="fas fa-th me-2"></i> Equipment Gallery</span>
        <span class="badge-count"><?= count($equipment) ?> items</span>
    </div>
    <div class="section-body">
        <div class="row g-4">
            <?php foreach ($equipment as $eq): ?>
            <div class="col-md-4 col-lg-3">
                <div class="equipment-card">
                    <?php if ($eq['image']): ?>
                        <img src="<?= UPLOAD_URL . htmlspecialchars($eq['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($eq['name']) ?>">
                    <?php else: ?>
                        <div class="card-img-placeholder"><i class="fas fa-desktop"></i></div>
                    <?php endif; ?>
                    <div class="card-body">
                        <div class="card-title"><?= htmlspecialchars($eq['name']) ?></div>
                        <div class="detail-row"><span class="label">Serial:</span> <?= htmlspecialchars($eq['serial_number']) ?></div>
                        <div class="detail-row"><span class="label">Type:</span> <?= htmlspecialchars($eq['type']) ?></div>
                        <div class="detail-row"><span class="label">Make/Model:</span> <?= htmlspecialchars($eq['make_model']) ?></div>
                        <div class="detail-row"><span class="label">Department:</span> <?= htmlspecialchars($eq['department']) ?></div>
                        <div class="detail-row"><span class="label">Location:</span> <?= htmlspecialchars($eq['location']) ?></div>
                        <div class="detail-row"><span class="label">Value:</span> $<?= number_format($eq['value'], 2) ?></div>
                    </div>
                    <div class="card-footer-custom">
                        <?= getStatusBadge($eq['status']) ?>
                        <span class="text-muted">ID: <?= $eq['id'] ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($equipment)): ?>
            <div class="col-12 text-center text-muted py-4">No equipment found. Add some using the form above.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole('lecturer');

$db = getDB();
$pageTitle = 'Browse Equipment';
$equipment = $db->query("SELECT * FROM equipment ORDER BY name")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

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
                        <img src="<?= UPLOAD_URL . htmlspecialchars($eq['image']) ?>" class="card-img-top" alt="">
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
                    </div>
                    <div class="card-footer-custom">
                        <?= getStatusBadge($eq['status']) ?>
                        <?php if ($eq['status'] === 'available'): ?>
                        <button class="btn btn-sm btn-aku" onclick="requestEquipment(<?= $eq['id'] ?>)">Request</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

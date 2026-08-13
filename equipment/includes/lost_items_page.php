<?php
$lostItems = $db->query("
    SELECT e.*,
        (SELECT u.full_name FROM equipment_requests er
         JOIN users u ON er.user_id = u.id
         WHERE er.equipment_id = e.id AND er.status = 'approved'
         ORDER BY er.processed_at DESC LIMIT 1) AS last_holder,
        (SELECT u.username FROM equipment_requests er
         JOIN users u ON er.user_id = u.id
         WHERE er.equipment_id = e.id AND er.status = 'approved'
         ORDER BY er.processed_at DESC LIMIT 1) AS last_holder_username
    FROM equipment e
    WHERE e.status = 'lost'
    ORDER BY COALESCE(e.lost_at, e.updated_at) DESC
")->fetchAll();

$lostValue = array_sum(array_column($lostItems, 'value'));
?>

<?php if (isset($_GET['recovered'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    Equipment marked as recovered and is now available again.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-search"></i></div>
            <div class="stat-info">
                <h3><?= count($lostItems) ?></h3>
                <p>Lost Items</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-info">
                <h3>$<?= number_format($lostValue, 2) ?></h3>
                <p>Total Lost Value</p>
            </div>
        </div>
    </div>
</div>

<div class="page-section">
    <div class="section-header red">
        <span><i class="fas fa-exclamation-triangle me-2"></i> Lost Equipment Register</span>
        <span class="badge-count"><?= count($lostItems) ?> items</span>
    </div>
    <div class="section-body">
        <?php if (empty($lostItems)): ?>
        <div class="text-center py-5 text-muted">
            <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
            <p class="mb-0">No lost equipment recorded.</p>
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr>
                        <th>Equipment</th>
                        <th>Serial</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Value</th>
                        <th>Last Holder</th>
                        <th>Date Reported</th>
                        <th>Notes</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lostItems as $item): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                            <small class="text-muted"><?= htmlspecialchars($item['type']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($item['serial_number']) ?></td>
                        <td><?= htmlspecialchars($item['department']) ?></td>
                        <td><?= htmlspecialchars($item['location']) ?></td>
                        <td>$<?= number_format($item['value'], 2) ?></td>
                        <td>
                            <?php if ($item['last_holder']): ?>
                                <?= htmlspecialchars($item['last_holder']) ?>
                                <small class="text-muted d-block">@<?= htmlspecialchars($item['last_holder_username']) ?></small>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $reported = $item['lost_at'] ?? $item['updated_at'];
                            echo $reported ? date('M j, Y', strtotime($reported)) : '—';
                            ?>
                        </td>
                        <td><?= $item['lost_notes'] ? htmlspecialchars($item['lost_notes']) : '<span class="text-muted">—</span>' ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-success" onclick="recoverLost(<?= $item['id'] ?>)">
                                <i class="fas fa-undo me-1"></i> Mark Recovered
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="page-section">
    <div class="section-header dark">
        <span><i class="fas fa-flag me-2"></i> Report Equipment as Lost</span>
    </div>
    <div class="section-body">
        <p class="text-muted mb-3">Select issued or available equipment to mark as lost. You can also mark items from the Issues/Returns page.</p>
        <?php
        $reportable = $db->query("
            SELECT * FROM equipment
            WHERE status IN ('issued', 'available', 'under_repair')
            ORDER BY name ASC
        ")->fetchAll();
        ?>
        <?php if (empty($reportable)): ?>
        <p class="text-muted mb-0">No equipment available to report as lost.</p>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-custom table-hover">
                <thead>
                    <tr><th>Name</th><th>Serial</th><th>Status</th><th>Department</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($reportable as $eq): ?>
                    <tr>
                        <td><?= htmlspecialchars($eq['name']) ?></td>
                        <td><?= htmlspecialchars($eq['serial_number']) ?></td>
                        <td><?= getStatusBadge($eq['status']) ?></td>
                        <td><?= htmlspecialchars($eq['department']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" onclick="markLost(<?= $eq['id'] ?>)">
                                <i class="fas fa-flag me-1"></i> Mark as Lost
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

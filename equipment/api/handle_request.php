<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$db = getDB();

switch ($action) {
    case 'request':
        $equipmentId = intval($input['equipment_id'] ?? 0);
        $comment = trim($input['comment'] ?? '');

        $eq = $db->prepare('SELECT * FROM equipment WHERE id = ? AND status = ?');
        $eq->execute([$equipmentId, 'available']);
        if (!$eq->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Equipment not available.']);
            exit;
        }

        $existing = $db->prepare('SELECT id FROM equipment_requests WHERE equipment_id = ? AND user_id = ? AND status IN (?, ?)');
        $existing->execute([$equipmentId, $_SESSION['user_id'], 'pending', 'approved']);
        if ($existing->fetch()) {
            echo json_encode(['success' => false, 'message' => 'You already have a pending/approved request for this equipment.']);
            exit;
        }

        $stmt = $db->prepare('INSERT INTO equipment_requests (equipment_id, user_id, comment) VALUES (?, ?, ?)');
        $stmt->execute([$equipmentId, $_SESSION['user_id'], $comment]);
        logAudit($_SESSION['user_id'], 'Equipment requested', "Requested equipment ID $equipmentId");

        $admins = $db->query("SELECT id FROM users WHERE role = 'admin'")->fetchAll();
        foreach ($admins as $admin) {
            createNotification($admin['id'], 'New Equipment Request', $_SESSION['full_name'] . ' requested equipment.');
        }

        echo json_encode(['success' => true]);
        break;

    case 'approve':
        requireRole(['admin', 'it_coordinator']);
        $requestId = intval($input['request_id'] ?? 0);

        $req = $db->prepare('SELECT er.*, e.name FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id WHERE er.id = ? AND er.status = ?');
        $req->execute([$requestId, 'pending']);
        $request = $req->fetch();
        if (!$request) {
            echo json_encode(['success' => false, 'message' => 'Request not found or already processed.']);
            exit;
        }

        $db->prepare('UPDATE equipment_requests SET status = ?, processed_at = NOW(), processed_by = ? WHERE id = ?')
           ->execute(['approved', $_SESSION['user_id'], $requestId]);
        $db->prepare('UPDATE equipment SET status = ? WHERE id = ?')
           ->execute(['issued', $request['equipment_id']]);

        createNotification($request['user_id'], 'Request Approved', "Your request for {$request['name']} has been approved.");
        logAudit($_SESSION['user_id'], 'Request approved', "Approved request #$requestId");
        echo json_encode(['success' => true]);
        break;

    case 'reject':
        requireRole(['admin', 'it_coordinator']);
        $requestId = intval($input['request_id'] ?? 0);

        $req = $db->prepare('SELECT er.*, e.name FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id WHERE er.id = ? AND er.status = ?');
        $req->execute([$requestId, 'pending']);
        $request = $req->fetch();
        if (!$request) {
            echo json_encode(['success' => false, 'message' => 'Request not found.']);
            exit;
        }

        $db->prepare('UPDATE equipment_requests SET status = ?, processed_at = NOW(), processed_by = ? WHERE id = ?')
           ->execute(['rejected', $_SESSION['user_id'], $requestId]);

        createNotification($request['user_id'], 'Request Rejected', "Your request for {$request['name']} has been rejected.");
        logAudit($_SESSION['user_id'], 'Request rejected', "Rejected request #$requestId");
        echo json_encode(['success' => true]);
        break;

    case 'return':
        $requestId = intval($input['request_id'] ?? 0);

        $req = $db->prepare('SELECT * FROM equipment_requests WHERE id = ? AND status = ?');
        $req->execute([$requestId, 'approved']);
        $request = $req->fetch();
        if (!$request) {
            echo json_encode(['success' => false, 'message' => 'Request not found or not approved.']);
            exit;
        }

        if ($request['user_id'] != $_SESSION['user_id'] && !in_array($_SESSION['role'], ['admin', 'it_coordinator'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
            exit;
        }

        $db->prepare('UPDATE equipment_requests SET status = ? WHERE id = ?')->execute(['returned', $requestId]);
        $db->prepare('UPDATE equipment SET status = ? WHERE id = ?')->execute(['available', $request['equipment_id']]);
        logAudit($_SESSION['user_id'], 'Equipment returned', "Returned request #$requestId");
        echo json_encode(['success' => true]);
        break;

    case 'mark_lost':
        requireRole(['admin', 'it_coordinator']);
        $equipmentId = intval($input['equipment_id'] ?? 0);
        $requestId = intval($input['request_id'] ?? 0);
        $notes = trim($input['notes'] ?? '');

        if ($requestId) {
            $req = $db->prepare('SELECT er.*, e.name, e.status AS equipment_status FROM equipment_requests er JOIN equipment e ON er.equipment_id = e.id WHERE er.id = ? AND er.status = ?');
            $req->execute([$requestId, 'approved']);
            $request = $req->fetch();
            if (!$request) {
                echo json_encode(['success' => false, 'message' => 'Issued request not found.']);
                exit;
            }
            $equipmentId = $request['equipment_id'];
            if (!$notes) {
                $notes = 'Marked lost from issued request #' . $requestId . ' (' . $request['name'] . ').';
            }
        }

        if (!$equipmentId) {
            echo json_encode(['success' => false, 'message' => 'Equipment not specified.']);
            exit;
        }

        $eq = $db->prepare('SELECT * FROM equipment WHERE id = ? AND status != ?');
        $eq->execute([$equipmentId, 'lost']);
        $equipment = $eq->fetch();
        if (!$equipment) {
            echo json_encode(['success' => false, 'message' => 'Equipment not found or already marked as lost.']);
            exit;
        }

        if (!$notes) {
            $notes = 'Reported as lost by ' . ($_SESSION['full_name'] ?? $_SESSION['username']);
        }

        $db->prepare('UPDATE equipment SET status = ?, lost_at = NOW(), lost_notes = ? WHERE id = ?')
           ->execute(['lost', $notes, $equipmentId]);

        logAudit($_SESSION['user_id'], 'Equipment marked lost', "{$equipment['name']} ({$equipment['serial_number']}): $notes");

        $admins = $db->query("SELECT id FROM users WHERE role IN ('admin', 'it_coordinator') AND id != " . intval($_SESSION['user_id']))->fetchAll();
        foreach ($admins as $admin) {
            createNotification($admin['id'], 'Equipment Reported Lost', "{$equipment['name']} ({$equipment['serial_number']}) has been marked as lost.");
        }

        echo json_encode(['success' => true]);
        break;

    case 'recover_lost':
        requireRole(['admin', 'it_coordinator']);
        $equipmentId = intval($input['equipment_id'] ?? 0);

        $eq = $db->prepare('SELECT * FROM equipment WHERE id = ? AND status = ?');
        $eq->execute([$equipmentId, 'lost']);
        $equipment = $eq->fetch();
        if (!$equipment) {
            echo json_encode(['success' => false, 'message' => 'Lost equipment not found.']);
            exit;
        }

        $db->prepare('UPDATE equipment SET status = ?, lost_at = NULL, lost_notes = NULL WHERE id = ?')
           ->execute(['available', $equipmentId]);

        logAudit($_SESSION['user_id'], 'Equipment recovered', "{$equipment['name']} ({$equipment['serial_number']}) marked as recovered/available.");
        echo json_encode(['success' => true]);
        break;

    case 'comment':
        requireRole(['admin', 'it_coordinator']);
        $requestId = intval($input['request_id'] ?? 0);
        $comment = trim($input['comment'] ?? '');
        if (!$comment) {
            echo json_encode(['success' => false, 'message' => 'Comment cannot be empty.']);
            exit;
        }

        $db->prepare('UPDATE equipment_requests SET admin_reply = ? WHERE id = ?')->execute([$comment, $requestId]);
        logAudit($_SESSION['user_id'], 'Admin comment', "Comment on request #$requestId");
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}

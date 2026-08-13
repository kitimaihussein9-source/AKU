document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
        setTimeout(function() {
            var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm delete actions
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });
});

function submitComment(requestId) {
    var input = document.getElementById('comment-' + requestId);
    var comment = input.value.trim();
    if (!comment) return;

    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'comment', request_id: requestId, comment: comment })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error submitting comment');
        }
    });
}

function approveRequest(requestId) {
    if (!confirm('Approve this equipment request?')) return;
    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'approve', request_id: requestId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert(data.message || 'Error');
    });
}

function rejectRequest(requestId) {
    if (!confirm('Reject this equipment request?')) return;
    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'reject', request_id: requestId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert(data.message || 'Error');
    });
}

function requestEquipment(equipmentId) {
    var comment = prompt('Enter reason for request (optional):');
    if (comment === null) return;

    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'request', equipment_id: equipmentId, comment: comment })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            alert('Request submitted successfully!');
            location.reload();
        } else {
            alert(data.message || 'Error submitting request');
        }
    });
}

function returnEquipment(requestId) {
    if (!confirm('Return this equipment?')) return;
    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'return', request_id: requestId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) location.reload();
        else alert(data.message || 'Error');
    });
}

function markLost(equipmentId, requestId) {
    var notes = prompt('Enter details about the lost item (optional):');
    if (notes === null) return;

    var payload = { action: 'mark_lost', notes: notes };
    if (requestId) payload.request_id = requestId;
    else payload.equipment_id = equipmentId;

    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            alert('Equipment marked as lost.');
            location.reload();
        } else {
            alert(data.message || 'Error marking equipment as lost.');
        }
    });
}

function recoverLost(equipmentId) {
    if (!confirm('Mark this equipment as recovered and available again?')) return;

    fetch('/equipment/api/handle_request.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'recover_lost', equipment_id: equipmentId })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            window.location.href = window.location.pathname + '?recovered=1';
        } else {
            alert(data.message || 'Error recovering equipment.');
        }
    });
}

<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['admin', 'it_coordinator']);

$db = getDB();
$pageTitle = 'Lost Items';

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/lost_items_page.php';
include __DIR__ . '/../includes/footer.php';

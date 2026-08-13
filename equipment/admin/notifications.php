<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$pageTitle = 'Notifications';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/notifications_page.php';
include __DIR__ . '/../includes/footer.php';

<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
$pageTitle = 'My Account';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/my_account_page.php';
include __DIR__ . '/../includes/footer.php';

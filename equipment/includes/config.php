<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'aku_equipment');

define('BASE_URL', '/equipment');
define('SITE_NAME', 'Aga Khan University');
define('SYSTEM_NAME', 'Equipment Management System');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

session_start();

date_default_timezone_set('Africa/Dar_es_Salaam');

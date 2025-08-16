<?php
// config.php - sesuaikan sesuai lingkungan XAMPP Anda
define('DB_HOST', 'localhost');
define('DB_NAME', 'turnitin_request_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// lokasi upload relatif terhadap public/
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
// url base (ubah jika folder berbeda). Untuk XAMPP biasanya '/turnitin_app/public/'
define('BASE_URL', '/turnitin_app/public/');

date_default_timezone_set('Asia/Jakarta');

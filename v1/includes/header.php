<?php
    define('commtext', 'TCDS_123!!');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: *');
    header('Access-Control-Allow-Methods: *');
    header('Content-Type: application/json');
    global $user_id;
    global $category_id;
    define('BASE_PATH', __DIR__);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // ========== Single flag: set true for production, false for local/Docker ==========
    define('IS_PROD', false);

    if (IS_PROD) {
        // Production: use script path so it works regardless of server docroot (/var/www/html, cPanel, etc.)
        define("url_config", dirname(__DIR__) . '/');
        define("other_urls", "https://crm.abhinavmep.com/api/");
        define('DB_SERVER', "localhost");
        define('DB_USER', "abhinav_mep_usr");
        define('DB_PASSWORD', "Abhinav@123!!");
        define('DB_DATABASE', "abhinavmep_db");
        define('FILE_PATH', 'http://' . $_SERVER['HTTP_HOST'] . ''. other_urls .'uploads/');
        define('FILE_STORE_PATH', $_SERVER['DOCUMENT_ROOT'] . ''. other_urls .'uploads/');
    } else {
        // Local / Docker: env-based or defaults
        $dbHost = getenv('DB_HOST');
        define('DB_SERVER', ($dbHost !== false && $dbHost !== '') ? $dbHost : 'localhost');
        define('DB_USER', getenv('DB_USER') ?: 'root');
        define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
        define('DB_DATABASE', getenv('DB_DATABASE') ?: 'abhinavmep_db');
        $apiBase = getenv('API_BASE_PATH');
        define("url_config", ($apiBase !== false && $apiBase !== '') ? rtrim($apiBase, '/') . '/' : (dirname(__DIR__) . '/'));
        $apiRoot = dirname(__DIR__);
        define("other_urls", dirname($apiRoot) . '/api/');
        define('FILE_STORE_PATH', (isset($apiRoot) ? $apiRoot : dirname(__DIR__)) . '/../uploads/');
        define('FILE_PATH', (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] . '/' : '') . 'api/uploads/');
    }
?>

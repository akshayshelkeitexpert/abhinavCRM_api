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
    // Use env for Docker/local stack; otherwise IS_PROD / IS_TEST
    $dbHost = getenv('DB_HOST');
    define('IS_PROD', $dbHost === false || $dbHost === '' ? true : false);
    define('IS_TEST', false);

    if ($dbHost !== false && $dbHost !== '') {
        // Docker or env-based local (MySQL + phpMyAdmin stack)
        define('DB_SERVER', $dbHost);
        define('DB_USER', getenv('DB_USER') ?: 'root');
        define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
        define('DB_DATABASE', getenv('DB_DATABASE') ?: 'cms');
        $apiBase = getenv('API_BASE_PATH');
        define("url_config", $apiBase !== false && $apiBase !== '' ? rtrim($apiBase, '/') . '/' : (dirname(__DIR__) . '/'));
        $apiRoot = dirname(__DIR__);
        define("other_urls", dirname($apiRoot) . '/api/');
    } elseif (IS_PROD) { // main on live domain
        define("url_config","/home4/tcdsierh/cms.tcdsitservices.com/api/v1/");
        define("other_urls","https://tcdsitservices.com/api/");
        define('DB_USER', "tcdsierh_cmsdb");
        define('DB_PASSWORD', "Cmsdb@123!!");
        define('DB_DATABASE', "tcdsierh_cms");
        define('DB_SERVER', "localhost");
    } elseif (IS_TEST) { // on test paramount domain
        define("url_config",'https://'.$_SERVER['HTTP_HOST']."/US/admin/api/v1/");
        define("other_urls","/US/admin/");
        define('DB_USER', "paramoun_demo");
        define('DB_PASSWORD', "Eracal_123!!");
        define('DB_DATABASE', "paramoun_letscincy");
        define('DB_SERVER', "localhost");
    } else { // local (XAMPP/MAMP without Docker)
        define("url_config", dirname(__DIR__) . '/');
        define("other_urls", (isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : dirname(dirname(__DIR__))) . '/api/');
        define('DB_USER', "root");
        define('DB_PASSWORD', "");
        define('DB_DATABASE', "cms");
        define('DB_SERVER', "localhost");
    }
    
    if ($dbHost !== false && $dbHost !== '') {
        define('FILE_STORE_PATH', (isset($apiRoot) ? $apiRoot : dirname(__DIR__)) . '/../uploads/');
        define('FILE_PATH', (isset($_SERVER['HTTP_HOST']) ? 'http://' . $_SERVER['HTTP_HOST'] . '/' : '') . 'api/uploads/');
    } else {
        define('FILE_PATH', 'http://' . $_SERVER['HTTP_HOST'] . ''. other_urls .'uploads/');
        define('FILE_STORE_PATH', $_SERVER['DOCUMENT_ROOT'] . ''. other_urls .'uploads/');
    }
?>

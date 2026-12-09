<?php
declare(strict_types=1);

// Minimal deployment check. Never returns credentials or raw database errors.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
try {
    $config = require __DIR__ . '/../config/database.php';
    foreach (['host','database','username','password'] as $key) {
        if (empty($config[$key]) || $config[$key] === 'SET_YOUR_INFINITYFREE_HOSTING_PASSWORD_HERE') {
            http_response_code(503);
            echo json_encode(['ok'=>false,'database'=>'not_configured','message'=>'Enter the InfinityFree hosting password in config/database.php after uploading.']);
            exit;
        }
    }
    $dsn = 'mysql:host='.$config['host'].';dbname='.$config['database'].';charset='.$config['charset'];
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->query('SELECT 1');
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode(['ok'=>true,'database'=>'connected','table_count'=>count($tables)]);
} catch (Throwable $e) {
    error_log('FindaWork health check: '.$e->getMessage());
    http_response_code(503);
    echo json_encode(['ok'=>false,'database'=>'connection_failed','message'=>'Check the host, database name, username and hosting password in config/database.php, then review the PHP error log.']);
}

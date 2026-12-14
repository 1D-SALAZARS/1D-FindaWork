<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
try {
 $c=require __DIR__.'/../config/database.php';
 if(empty($c['password'])) throw new RuntimeException('Enter your database password in config/database.php.');
 $p=new PDO("mysql:host={$c['host']};dbname={$c['database']};charset=utf8mb4",$c['username'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
 $tables=$p->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
 echo json_encode(['ok'=>true,'database'=>'connected','tables'=>count($tables)]);
} catch(Throwable $e) { http_response_code(503); echo json_encode(['ok'=>false,'error'=>$e->getMessage()]); }
<?php
declare(strict_types=1);

/*
 * FindaWork JSON API starter for InfinityFree shared hosting.
 * Routes: ?action=register|login|logout|me|categories|jobs|post_job|apply|save_job
 * This API uses same-origin PHP sessions and PDO prepared statements.
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function body(): array {
    $data = json_decode(file_get_contents('php://input') ?: '', true);
    return is_array($data) ? $data : $_POST;
}
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $config = require __DIR__ . '/../config/database.php';
    foreach (['host','database','username','password'] as $key) {
        if (empty($config[$key]) || str_starts_with((string)$config[$key], 'YOUR_') || $config[$key] === 'CHANGE_THIS_TO_YOUR_DATABASE_PASSWORD') {
            respond(503, ['ok'=>false,'error'=>'Database is not configured. Update config/database.php with your InfinityFree MySQL details.']);
        }
    }
    $dsn = 'mysql:host='.$config['host'].';dbname='.$config['database'].';charset='.$config['charset'];
    $pdo = new PDO($dsn, $config['username'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function require_user(): int {
    if (empty($_SESSION['user_id'])) respond(401, ['ok'=>false,'error'=>'Please log in first.']);
    return (int)$_SESSION['user_id'];
}
function clean_string(array $data, string $key, int $max = 255): string {
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '' || mb_strlen($value) > $max) respond(422, ['ok'=>false,'error'=>"Please provide a valid {$key}."]);
    return $value;
}

$action = (string)($_GET['action'] ?? '');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $pdo = db();
    switch ($action) {
        case 'register':
            if ($method !== 'POST') respond(405, ['ok'=>false,'error'=>'Method not allowed.']);
            $data = body();
            $name = clean_string($data, 'fullname', 120);
            $email = filter_var(trim((string)($data['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $phone = clean_string($data, 'phone', 20);
            $password = (string)($data['password'] ?? '');
            $role = (string)($data['role'] ?? 'worker');
            if (!$email) respond(422, ['ok'=>false,'error'=>'Enter a valid email address.']);
            if (strlen($password) < 8) respond(422, ['ok'=>false,'error'=>'Password must be at least 8 characters.']);
            if (!in_array($role, ['worker','employer','both'], true)) respond(422, ['ok'=>false,'error'=>'Choose a valid account type.']);
            $stmt = $pdo->prepare('INSERT INTO users (full_name,email,phone,password_hash,role) VALUES (?,?,?,?,?)');
            try { $stmt->execute([$name,$email,$phone,password_hash($password, PASSWORD_DEFAULT),$role]); }
            catch (PDOException $e) {
                if ($e->getCode() === '23000') respond(409, ['ok'=>false,'error'=>'That email address or phone number is already registered.']);
                throw $e;
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            respond(201, ['ok'=>true,'message'=>'Account created.','user'=>['id'=>$_SESSION['user_id'],'name'=>$name,'role'=>$role]]);

        case 'login':
            if ($method !== 'POST') respond(405, ['ok'=>false,'error'=>'Method not allowed.']);
            $data = body();
            $email = trim((string)($data['email'] ?? $data['username'] ?? ''));
            $password = (string)($data['password'] ?? '');
            $stmt = $pdo->prepare('SELECT id,full_name,email,password_hash,role,is_active FROM users WHERE email=? LIMIT 1');
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) {
                respond(401, ['ok'=>false,'error'=>'Incorrect email or password.']);
            }
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            respond(200, ['ok'=>true,'user'=>['id'=>(int)$user['id'],'name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']]]);

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            }
            session_destroy();
            respond(200, ['ok'=>true,'message'=>'Logged out.']);

        case 'me':
            $id = require_user();
            $stmt = $pdo->prepare('SELECT id,full_name,email,phone,role,bio,profile_photo,address,barangay,city,province,created_at FROM users WHERE id=?');
            $stmt->execute([$id]);
            respond(200, ['ok'=>true,'user'=>$stmt->fetch()]);

        case 'categories':
            $rows = $pdo->query('SELECT id,name,slug FROM categories WHERE is_active=1 ORDER BY name')->fetchAll();
            respond(200, ['ok'=>true,'categories'=>$rows]);

        case 'jobs':
            $search = trim((string)($_GET['q'] ?? ''));
            $category = trim((string)($_GET['category'] ?? ''));
            $sql = "SELECT j.id,j.title,j.description,j.location,j.work_date,j.pay_amount,j.pay_unit,j.created_at,c.name AS category,u.full_name AS employer
                    FROM jobs j JOIN categories c ON c.id=j.category_id JOIN users u ON u.id=j.employer_id
                    WHERE j.status='open'";
            $params = [];
            if ($search !== '') {
                $sql .= ' AND (j.title LIKE ? OR j.description LIKE ? OR j.location LIKE ?)';
                $like = '%'.$search.'%'; array_push($params,$like,$like,$like);
            }
            if ($category !== '') { $sql .= ' AND c.slug=?'; $params[] = $category; }
            $sql .= ' ORDER BY j.created_at DESC LIMIT 100';
            $stmt = $pdo->prepare($sql); $stmt->execute($params);
            respond(200, ['ok'=>true,'jobs'=>$stmt->fetchAll()]);

        case 'post_job':
            if ($method !== 'POST') respond(405, ['ok'=>false,'error'=>'Method not allowed.']);
            $userId = require_user();
            $data = body();
            $title = clean_string($data,'title',160);
            $description = clean_string($data,'description',10000);
            $location = clean_string($data,'location',255);
            $categoryId = filter_var($data['category_id'] ?? null, FILTER_VALIDATE_INT);
            $pay = filter_var($data['pay_amount'] ?? null, FILTER_VALIDATE_FLOAT);
            $unit = (string)($data['pay_unit'] ?? 'day');
            if (!$categoryId || !$pay || $pay <= 0 || !in_array($unit,['hour','day','job'],true)) respond(422,['ok'=>false,'error'=>'Check the category and payment details.']);
            $stmt = $pdo->prepare("INSERT INTO jobs (employer_id,category_id,title,description,location,work_date,pay_amount,pay_unit,status) VALUES (?,?,?,?,?,?,?,?,'open')");
            $stmt->execute([$userId,$categoryId,$title,$description,$location,($data['work_date'] ?? '') ?: null,$pay,$unit]);
            respond(201,['ok'=>true,'job_id'=>(int)$pdo->lastInsertId(),'message'=>'Job posted.']);

        case 'apply':
            if ($method !== 'POST') respond(405,['ok'=>false,'error'=>'Method not allowed.']);
            $userId = require_user(); $data = body();
            $jobId = filter_var($data['job_id'] ?? null,FILTER_VALIDATE_INT);
            if (!$jobId) respond(422,['ok'=>false,'error'=>'Choose a valid job.']);
            $stmt = $pdo->prepare("INSERT INTO job_applications (job_id,applicant_id,cover_message) SELECT id,?,? FROM jobs WHERE id=? AND status='open'");
            $stmt->execute([$userId,trim((string)($data['cover_message'] ?? '')),$jobId]);
            if (!$stmt->rowCount()) respond(409,['ok'=>false,'error'=>'This job is unavailable or you already applied.']);
            respond(201,['ok'=>true,'message'=>'Application submitted.']);

        case 'save_job':
            if ($method !== 'POST') respond(405,['ok'=>false,'error'=>'Method not allowed.']);
            $userId = require_user(); $data = body();
            $jobId = filter_var($data['job_id'] ?? null,FILTER_VALIDATE_INT);
            if (!$jobId) respond(422,['ok'=>false,'error'=>'Choose a valid job.']);
            $stmt = $pdo->prepare('INSERT IGNORE INTO saved_jobs (user_id,job_id) VALUES (?,?)');
            $stmt->execute([$userId,$jobId]);
            respond(200,['ok'=>true,'saved'=>true]);

        default:
            respond(404,['ok'=>false,'error'=>'Unknown API action.']);
    }
} catch (Throwable $e) {
    error_log('FindaWork API error: '.$e->getMessage());
    respond(500,['ok'=>false,'error'=>'A server error occurred. Check the hosting PHP error log.']);
}

<?php
// config.php
declare(strict_types=1);

date_default_timezone_set('Asia/Riyadh');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
               || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

define('SITE_URL', 'https://jeddahkitchens.online');
define('DB_HOST', 'localhost');
define('DB_NAME', 'u315614949_ms');
define('DB_USER', 'u315614949_user');
define('DB_PASS', '9@s46U~f');

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('خطأ في الاتصال بقاعدة البيانات. يرجى التأكد من استيراد ملف database.sql وإعدادات Hostinger.');
}

/**
 * تهيئة كلمة المرور الافتراضية للمدير تلقائياً بتشفير Bcrypt الآمن عند أول تشغيل
 * اسم المستخدم الافتراضي: admin
 * كلمة المرور الافتراضية: Admin@2026
 */
function ensure_default_admin(PDO $pdo): void {
    try {
        $stmt = $pdo->query("SELECT id, password_hash FROM admins LIMIT 1");
        $admin = $stmt->fetch();
        if (!$admin) {
            $hash = password_hash('Admin@2026', PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO admins (username, full_name, email, password_hash) VALUES (?, ?, ?, ?)");
            $ins->execute(['admin', 'المهندس محمود هاشم رشوان', 'admin@jeddahkitchens.online', $hash]);
        } elseif ($admin['password_hash'] === 'INIT_DEFAULT_ADMIN') {
            $hash = password_hash('Admin@2026', PASSWORD_DEFAULT);
            $upd = $pdo->prepare("UPDATE admins SET password_hash = ? WHERE id = ?");
            $upd->execute([$hash, $admin['id']]);
        }
    } catch (Throwable $t) {
        // يتجاهل في حال لم يتم استيراد الجدول بعد
    }
}
ensure_default_admin($pdo);

/**
 * حماية المخرجات من XSS
 */
function e(mixed $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * جلب كافة الإعدادات كمصفوفة
 */
function get_all_settings(PDO $pdo): array {
    $settings = [];
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

/**
 * قراءة إعداد معين مع قيمة افتراضية
 */
function s(array $settings, string $key, string $default = ''): string {
    return isset($settings[$key]) && $settings[$key] !== '' ? (string)$settings[$key] : $default;
}

/**
 * توليد والتحقق من رمز الحماية CSRF
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * التحقق من تسجيل دخول المدير
 */
function is_admin_logged_in(): bool {
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function require_admin_login(): void {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
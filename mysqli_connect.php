<?php
// 连接按需创建。数据库账户只需 library 库的 SELECT、INSERT、UPDATE、DELETE。
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Shanghai');
session_start(['use_strict_mode' => 1, 'cookie_httponly' => 1, 'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);

function db(): mysqli
{
    static $db;
    if (!$db) {
        $db = new mysqli(getenv('DB_HOST') ?: '127.0.0.1', getenv('DB_USER') ?: 'library_app',
            (string)getenv('DB_PASSWORD'), getenv('DB_NAME') ?: 'library', (int)(getenv('DB_PORT') ?: 3306));
        $db->set_charset('utf8mb4');
    }
    return $db;
}

function statement(string $sql, array $params): mysqli_stmt
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function rows(string $sql, array $params = []): mysqli_result
{
    return statement($sql, $params)->get_result();
}

function one(string $sql, array $params = []): ?array
{
    return rows($sql, $params)->fetch_assoc();
}

function change(string $sql, array $params = []): int
{
    return statement($sql, $params)->affected_rows;
}

function transaction(callable $work): void
{
    db()->begin_transaction();
    try {
        $work();
        db()->commit();
    } catch (Throwable $error) {
        db()->rollback();
        throw $error;
    }
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $target, string $notice = ''): never
{
    if ($notice !== '') {
        $_SESSION['notice'] = $notice;
    }
    header('Location: ' . $target, true, 303);
    exit;
}

function showNotice(): void
{
    if (isset($_SESSION['notice'])) {
        echo '<script>alert(', json_encode($_SESSION['notice'], JSON_HEX_TAG), ')</script>';
        unset($_SESSION['notice']);
    }
}

function reject(string $message, int $status = 400): never
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<meta name="viewport" content="width=device-width, initial-scale=1"><p>', h($message),
        '</p><button onclick="history.back()">返回</button>';
    exit;
}

set_exception_handler(function (Throwable $e) {
    if ($e instanceof DomainException) {
        reject($e->getMessage(), 409);
    }
    error_log(get_class($e) . ' code=' . $e->getCode() . ' at ' . basename($e->getFile()) . ':' . $e->getLine());
    if ($e instanceof mysqli_sql_exception && $e->getCode() === 1062) {
        reject('编号已存在，请检查后重试。', 409);
    }
    reject('操作未完成，请检查输入或联系管理员。', 500);
});

function postRequest(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function field(string $key, bool $required = true): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value) || ($required && trim($value) === '')) {
        reject('请检查输入内容。');
    }
    return $value;
}

function positiveId($value, int $max = PHP_INT_MAX): int
{
    if (!is_string($value) || !preg_match('/^[0-9]+$/D', $value)) {
        reject('编号格式错误。');
    }
    $id = filter_var(ltrim($value, '0'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>$max]]);
    if (!$id) {
        reject('编号超出范围。');
    }
    return $id;
}

function dateField(string $key): ?string
{
    $date = trim(field($key, false));
    if ($date === '') {
        return null;
    }
    if (!preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/D', $date, $m)
        || $m[1] < 1000 || !checkdate($m[2], $m[3], $m[1])) {
        reject('请按 YYYY-MM-DD 格式输入有效日期。');
    }
    return $date;
}

function tokenField(): string
{
    return '<input type="hidden" name="csrf" value="' . h($_SESSION['csrf']) . '">';
}

function requirePost(): void
{
    if (!postRequest()) {
        header('Allow: POST');
        reject('请通过页面按钮提交。', 405);
    }
    if (!isset($_SESSION['csrf']) || !is_string($_POST['csrf'] ?? null)
        || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        reject('表单已失效，请刷新后重试。', 403);
    }
}

function requireRole(string $role): int
{
    if (!isset($_SESSION['userid'])) {
        redirect('index.php', '您尚未登录，必须登录！');
    }
    if (($_SESSION['role'] ?? '') !== $role) {
        reject('无权访问该页面。', 403);
    }
    if (postRequest()) {
        requirePost();
    }
    $id = $_SESSION['userid'];
    $account = $role === 'admin'
        ? one('SELECT admin_id FROM admin WHERE admin_id=?', [$id])
        : one('SELECT reader_id FROM reader_card WHERE reader_id=?', [$id]);
    if (!$account) {
        redirect('index.php', '账户已失效，请重新登录。');
    }
    return $id;
}

function searchPattern(string $term): string
{
    return '%' . strtr($term, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
}

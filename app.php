<?php
session_start(); // phải nằm đầu file, trước mọi output

ini_set('display_errors', 1);
error_reporting(E_ALL);

$url = parse_url(getenv('DATABASE_URL'));
$dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $url['host'], $url['port'] ?? 5432, ltrim($url['path'], '/'));

try {
    $pdo = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    error_log('DB connect error: ' . $e->getMessage());
    exit('Database connection failed');
}

class AppDb
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Tương đương $app->db->get('table')
    public function get(string $table): array
    {
        // Tên bảng không đến từ người dùng, nhưng vẫn kiểm tra cho chắc
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
            throw new InvalidArgumentException("Tên bảng không hợp lệ: $table");
        }
        $stmt = $this->pdo->query("SELECT * FROM \"$table\"");
        return $stmt->fetchAll();
    }

    // Tương đương $app->db->rawQueryOne($sql, $params)
    public function rawQueryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    // Tương đương $app->db->rawQuery($sql, $params)
    public function rawQuery(string $sql, array $params = []): array
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}

$app = new stdClass();
$app->db = new AppDb($pdo);
<?php
include '../../login/session.php';

$url = parse_url(getenv('DATABASE_URL'));
$dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $url['host'], $url['port'] ?? 5432, ltrim($url['path'], '/'));
$pdo = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']), [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('ID không hợp lệ.');
}

$stmt = $pdo->prepare('DELETE FROM order_details WHERE id = :id');
$stmt->execute([':id' => $id]);
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Delete Order</title>
    </head>
    <body>
        <?php if ($stmt->rowCount() > 0): ?>
            <p>Record deleted successfully!</p>
        <?php else: ?>
            <p>No order found to delete.</p>
        <?php endif; ?>
        <a href="../orderdetail/">Back</a>
    </body>
</html>
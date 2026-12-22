<?php
include '../../login/session.php';

$url = parse_url(getenv('DATABASE_URL'));
$dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $url['host'], $url['port'] ?? 5432, ltrim($url['path'], '/'));
$pdo = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']), [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Invalid ID.');
}

// Xử lý cập nhật TRƯỚC khi in HTML
$message = '';
$newStatus = filter_input(INPUT_POST, 'status', FILTER_VALIDATE_INT);
if ($newStatus) {
    $stmt = $pdo->prepare('UPDATE order_details SET status = :status WHERE id = :id');
    $stmt->execute([':status' => $newStatus, ':id' => $id]);
    $message = 'Changed status successfully!';
}

$stmt = $pdo->prepare('SELECT * FROM order_details WHERE id = :id');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if (!$row) {
    die('Order not found.');
}
$currentStatus = (int)($row['status'] ?? 1);
?>

<!DOCTYPE html>
<html>
    <head>
	<meta charset="UTF-8">
        <title>Change Status</title>
        <style>
            
            table,th,td{
                border-spacing: 0;
                border: 1px solid;
                margin: 5px;
            }
        </style>
    </head>
    <body>
        
        <?php if ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
        
        <form action="" method="POST">
            <table border = 1>
                <tr>
                    <th>Status</th>
                    <td>
                        <select name="status">
                            <?php
                            $options = [1 => 'New', 2 => 'In progress', 3 => 'Cancel', 4 => 'Complete'];
                            foreach ($options as $value => $label):
                            ?>
                                <option value="<?= $value ?>" <?= $value === $currentStatus ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Function</th>
                    <td><input type="submit" value="Finish changing status"></td>
                </tr>
            </table>
        </form>

        <a href="../orderdetail/">Back</a>

    </body>
</html>


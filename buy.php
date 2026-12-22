<?php 
// Kết nối PostgreSQL từ biến môi trường DATABASE_URL (Render)
$url = parse_url(getenv('DATABASE_URL'));
$dsn = sprintf(
    'pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $url['host'],
    $url['port'] ?? 5432,
    ltrim($url['path'], '/')
);

try {
    $pdo = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    error_log('DB connect error: ' . $e->getMessage());
    die('Could not connect to the database.');
}

// Lấy thông tin xe
$car_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$car_id) {
    die('Invalid car.');
}

$stmt = $pdo->prepare('SELECT * FROM cars WHERE id = :id');
$stmt->execute([':id' => $car_id]);
$row = $stmt->fetch();

if (!$row) {
    die('Car not found.');
}

$car_name  = $row['name'];
$car_price = $row['price'];
$message   = '';

// Xử lý đặt hàng
$isAjax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
if (filter_input(INPUT_POST, 'name')) {
$ok = false;
 try {
    $stmt = $pdo->prepare(
        'INSERT INTO order_details (name, email, phone_number, car_id, car_name, car_price)
         VALUES (:name, :email, :phone_number, :car_id, :car_name, :car_price)
         RETURNING id'
    );

        $stmt->execute([
            ':name'         => filter_input(INPUT_POST, 'name'),
            ':email'        => filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL),
            ':phone_number' => filter_input(INPUT_POST, 'phone_number'),
            ':car_id'       => $car_id,      // lấy từ DB, không tin input ẩn
            ':car_name'     => $car_name,
            ':car_price'    => $car_price,
        ]);
	$ok = (bool) $stmt->fetchColumn();
        
    } catch (PDOException $e) {
        error_log('Insert error: ' . $e->getMessage());
    }

$message = $ok
        ? 'Thank you for your order! We will contact you soon!'
        : 'Order failed, please try again.';
// Nếu là AJAX thì trả JSON và dừng, không in HTML
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $ok, 'message' => $message]);
        exit;
    }
}

?>

<!DOCTYPE html>
<html>
    <head>
<meta charset="UTF-8">
        <title>Buy Page</title>
    </head>
    <body>
        
    Are you sure you want to buy <br>
    <img width="200px" src="/upload/<?= htmlspecialchars($row['image']) ?>" alt=""/>
    <br>
    <?= htmlspecialchars($car_name) ?>
    (<span style="color:green">$<?= htmlspecialchars($car_price) ?></span>) ?
    <br><br>
    If yes, please fill in the following form:
         <p id="msg" style="font-weight:bold"></p>
        
         <form id="orderForm" action="" method="POST">
<table>
            <tr><td><label>Name:</label></td><td><input name="name" type="text" required></td></tr>
            <tr><td><label>Email:</label></td><td><input name="email" type="email" required></td></tr>
            <tr><td><label>Phone Number:</label></td><td><input name="phone_number" type="text" required></td></tr>
	    <tr><td colspan="2"><input type="submit" value="Buy"></td></tr>
</table>
        </form>
        
        <br>
         <a href="#" onclick="window.history.back(); return false;">Back</a>
	
<script>
const form = document.getElementById('orderForm');
const msg  = document.getElementById('msg');

form.addEventListener('submit', async (e) => {
    e.preventDefault(); // chặn tải lại trang

    const btn = form.querySelector('input[type=submit]');
    btn.disabled = true;
    msg.textContent = '';

    try {
        const res = await fetch(window.location.href, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        msg.textContent = data.message;
        msg.style.color = data.success ? 'green' : 'red';
        if (data.success) form.reset();
    } catch (err) {
        msg.textContent = 'Connection error, please try again.';
        msg.style.color = 'red';
    } finally {
        btn.disabled = false;
    }
});
</script>

    </body>
</html>

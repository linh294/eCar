<?php
include '../../login/session.php';

$url = parse_url(getenv('DATABASE_URL'));
$dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
    $url['host'], $url['port'] ?? 5432, ltrim($url['path'], '/'));
$pdo = new PDO($dsn, urldecode($url['user']), urldecode($url['pass']), [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$order_details = $pdo->query('SELECT * FROM order_details ORDER BY id DESC')->fetchAll();

$listStatus = 
[
    1 => 'New',
    2 => 'In progress', 
    3 => 'Cancel',
    4 => 'Complete'
];

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<h1>Admin - List of Order Details</h1>

<hr>
<div>
<b>Menu:</b> 
<a href="../brands/">Brands</a> |
<a href="../cars/">Cars</a> |
<a href="../categories/">Categories</a> |
<a href="../orderdetail/">Order Details</a> |
<a href="../aboutus">About Us</a> |
<a href="../contactus/">Contact Us</a> |
<a href="../logout.php">Log out</a>
</div>
<hr>

<table border=1 class="datatable table">
    <thead>
	<tr>
		<th>ID</th>
		<th>Car ID</th>
                <th>Car Name</th>
		<th>Car Price</th>
                <th>Customer's Name</th>
                <th>Customer's Email</th>
                <th>Customer's Phone Number</th>
                <th>Status</th> 
                <th style="text-align:center">Function</th> 
	</tr>
    </thead>
    <tbody>
	<?php foreach($order_details as $row): ?>
	<tr>
		<td><?php echo $row['id']?></td>
		<td><?php echo $row['car_id']?></td>
                <td><?php echo $row['car_name']?></td>
                <td><?php echo $row['car_price']?></td>
                <td><?php echo $row['name']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['phone_number']?></td>
		<td><?= htmlspecialchars($listStatus[$row['status']] ?? 'Unknown') ?></td>
                <td>
                <center>
                    	<a href="update.php?id=<?= (int)$row['id'] ?>">Change status</a>
               		<a style="color:red" href="delete.php?id=<?= (int)$row['id'] ?>" onclick="return checkDelete()">Delete</a>
                </center>
            </td>
	</tr>
	<?php endforeach; ?>
    </tbody>
</table>

<script>
$('.datatable').DataTable();
function checkDelete() {
        return confirm('Are you sure you want to delete?');
    }
</script>
<?php

// Display log
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Init global variable
$app = new stdClass();

// Load config
$app->config = require __DIR__ . '/config.php';

// Load database tool

require_once __DIR__ . '/lib/MysqliDb.php';

$app->config = require __DIR__ . '/config.php';

// Kết nối MySQL có SSL (TiDB Cloud bắt buộc TLS)
$conn = mysqli_init();
mysqli_ssl_set($conn, null, null, __DIR__ . '/certs/ca.pem', null, null);

if (!mysqli_real_connect(
    $conn,
    $app->config['DB_HOST'],
    $app->config['DB_USERNAME'],
    $app->config['DB_PASSWORD'],
    $app->config['DB_DATABASE'],
    $app->config['DB_PORT'],
    null,
    MYSQLI_CLIENT_SSL
)) {
    error_log('MySQL connect error: ' . mysqli_connect_error());
    exit('Database connection failed');
}
mysqli_set_charset($conn, 'utf8mb4');

// Thư viện MysqliDb
require_once __DIR__ . '/lib/MysqliDb.php';

//Insert Update Delete variables
//$conn = mysqli_connect($app->config['DB_HOST'], $app->config['DB_USERNAME'], $app->config['DB_PASSWORD'], $app->config['DB_DATABASE']);
$app->db = new MysqliDb($conn);

//Table Columns
$name = filter_input(INPUT_POST, "name");
$status = filter_input(INPUT_POST, "status");
$created = filter_input(INPUT_POST, "created");
$modified = filter_input(INPUT_POST, "modified");

$brand_id = filter_input(INPUT_POST, "brand_id");
$category_id = filter_input(INPUT_POST, "category_id");
$category = filter_input(INPUT_POST, "category");
$price = filter_input(INPUT_POST, "price");
$image = filter_input(INPUT_POST, "image");
$detail = filter_input(INPUT_POST, "detail");
$companydetail = filter_input(INPUT_POST, "companydetail");
$status = filter_input(INPUT_POST, "status");

//Columns of 'events' table
$date = filter_input(INPUT_POST, "date");
$event = filter_input(INPUT_POST, "event");

//Columns of 'company' table
$address = filter_input(INPUT_POST, "address");
$email = filter_input(INPUT_POST, "email");

$story = filter_input(INPUT_POST, "story");

//GET ID
$id=filter_input(INPUT_GET, "id");
    
// Start session
session_start();

?>

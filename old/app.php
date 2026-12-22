<?php
// Display log
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Init global variable
$app = new stdClass();

// Load config
$app->config = include 'config.php';

// Load database tool

require_once ('lib/MysqliDb.php');

$app->db = new MysqliDb($app->config['DB_HOST'], $app->config['DB_USERNAME'], $app->config['DB_PASSWORD'], $app->config['DB_DATABASE']);

//Insert Update Delete variables
$conn = mysqli_connect($app->config['DB_HOST'], $app->config['DB_USERNAME'], $app->config['DB_PASSWORD'], $app->config['DB_DATABASE']);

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

<!DOCTYPE html>
<html>
    <head>          
        <meta charset="UTF-8">      
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
        <link href="/assets/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css"/>
        <script src="/assets/js/jQuery/jquery-3.4.1.min.js" type="text/javascript"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    </head>
    <body>
        <script src="/assets/DataTables/datatables.min.js" type="text/javascript"></script>
        <script src="/assets/DataTables/DataTables-1.10.18/js/dataTables.bootstrap4.min.js" type="text/javascript"></script>
    </body>
</html>

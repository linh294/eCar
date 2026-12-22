<?php
include __DIR__ . '/../app.php';

$events    = $pdo->query('SELECT * FROM events ORDER BY date ASC')->fetchAll();
$companies = $pdo->query('SELECT * FROM company')->fetchAll();

$brands     = $pdo->query('SELECT * FROM brands')->fetchAll();
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>About Us Page</title>
        <style>
            .header{
                font-weight:bold;
            }
            .footer{
                text-align:center;
                width:100%;
            }
        </style>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </head>
    <body>

        <table>
            <tr>
                <td colspan="6"><img src="../assets/img/carvan.jpg" alt="Carvan" width=150px height=150px></td>
            </tr>
        </table>

        <?php include '../menu.php'; ?>

        <table>
            <tr>
                <td colspan="2">

                    <?php
                    echo "<hr>";

                    foreach ($companies as $row):
                        echo nl2br($row['detail']);
                    endforeach;
                    ?>
                    <hr>
                </td>
            </tr>
            <tr>
                <th>Date</th>
                <th>Event</th>
            </tr>

            <?php foreach ($events as $row): ?>
                <tr>
                    <td><?php echo $row['date']; ?></td>
                    <td><?php echo $row['event']; ?></td>
                </tr>
            <?php endforeach; ?>

        </table>

        <?php include '../menu.php';?>
        
        <table class="footer">
            <tr>
                <td>
                    CARVAN AUTO<br>
                    Copyright © 2019 carvan.com
                </td>
            </tr>
        </table>
                
    </body>
</html>
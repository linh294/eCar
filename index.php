<?php
include __DIR__ . '/app.php';

// 2 xe ngẫu nhiên
$cars = $pdo->query('SELECT * FROM cars ORDER BY RANDOM() LIMIT 2')->fetchAll();

$brands     = $pdo->query('SELECT * FROM brands')->fetchAll();
$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Home Page</title>
        <style>
            .header{
                font-weight:bold;
            }
            .footer{
                text-align:center;
                width:100%;
            }
        </style>

        <!-- Latest compiled and minified CSS -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

        <!-- jQuery library -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

        <!-- Popper JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>

        <!-- Latest compiled JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    </head>
    <body>

        <table>
            <tr>
                <td colspan="6"><img src="assets/img/carvan.jpg" alt="Carvan" width=150px height=150px></td>
            </tr>
        </table>

        <?php include 'menu.php'; ?>

        <table>
            <tr>
                <td class="header">Cars for sale at CARVAN AUTO</td>
            </tr>
        </table>

        <table class="selling">
            <?php foreach ($cars as $row): ?>
                <tr>
                    <td>
                        <?php echo $row['name'] ?>
                        <br>
                        <img width="370px" src="/upload/<?php echo $row['image'] ?>" />
                        <br>
                        <div class="price">$<?php echo $row['price'] ?></div>
                        <a href="buy.php?id=<?php echo $row['id'] ?>">Buy</a>
                    </td>
                    <td class="rowdetail">
                        <!-- /n to <br> -->
                        <?php echo nl2br($row['detail']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        </table>

        <?php include 'menu.php'; ?>

        <table class="footer">
            <tr>
                <td>
                    CARVAN AUTO<br>
                    Copyright © 2019-2026 carvan.com
                </td>
            </tr>
        </table>

    </body>
</html>

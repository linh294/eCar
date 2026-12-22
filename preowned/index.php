<?php
include '../app.php';

$cars = $app->db->get('cars');
$brands = $app->db->get('brands');
$categories = $app->db->get('categories');
?>

<!DOCTYPE html>
<html>
    <head>
        <title>PreOwned Cars Page</title>
        <style>
            
            .footer{
                text-align:center;
                width:100%;
            }
            .detail{
                width:280px;
            }
            .detailofdetail
            {
                text-align:left;
            }
            .story
            {
                text-align:left;
            }
        </style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    </head>
    <body>
        <table class="header">
        <table>
            <tr>
                <td colspan="6"><img src="../assets/img/carvan.jpg" alt="Carvan" width=150px height=150px></td>
            </tr>
        </table>

            <?php include "../menu.php"; ;?>

        <table class="selling">
            <tr>
                <th>PreOwned Car's Name</th>
                <th class="detail">Detail</th>
                <th>Story</th>
            </tr>
            
            <?php foreach($cars as $row):?>
            <tr>
                <td>
                    <?php if($row['status']==2) 
                {
                            echo $row['name']."<br>";
                    ?>
                            <img width="200px" src="/upload/<?php echo $row['image'] ?>" />
                    <?php
                                echo "<div class='price'>$".$row['price']."</div>";
                                echo "<a href=\"../buy.php?id=". $row['id'] . "\">Buy</a>";
                }
                    ?> 
                    
                </td>
                <td class="detailofdetail"><?php if($row['status']==2) echo nl2br($row['detail']);?></td>
                <td><?php if($row['status']==2) echo "<div class=\"story\">".nl2br($row['story'])."</div>";?></td>
            </tr>
            <?php endforeach;?>
            
        </table>

        <?php include '../menu.php'; ?>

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

<?php
include '../app.php';

$brands = $app->db->get('brands');

$cars = $app->db->get('cars');

$categories = $app->db->get('categories');

if(isset($_GET['id']))
{
    $category = $app->db->rawQueryOne('select * from categories where id = ?', [$_GET['id']]);
}

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Range of Cars Page</title>
        <style>
                   
.carlist
{
    font-weight: bold;
}
.categorydetail
{
    text-align:justify;
}

.footer{
                text-align:center;
                width:100%;
       }
       .price2{
           width:100px;
       }
       
       .detail
       {
           text-align:left;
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
        
        <?php include "../menu.php";?>
            
            <table class="selling">
                <?php if(isset($category)): ?>
                <tr class="carlist">
                    <td>Category</td>
                    <td colspan="3">Detail</td>
                </tr>
                <tr>
                    <td>
                        <?php echo $category['category'] ?>
                    </td>
                    <td class="categorydetail" colspan="3">
                        <?php echo nl2br($category['detail']) ?>
                    </td>
                </tr>
                <?php endif;?>
                
                <tr>
                    <td colspan="4"><b>List of Cars</b></td>
                </tr>
                <tr class="carlist">
                    <td>Car Name</td>
                    <td>Price</td>
                    <td>Image</td>
                    <td>Detail</td>
                </tr>
                
                <!--Start - Show list of cars by category-->
                <?php foreach ($cars as $row):?>
                <?php if(!isset($category) || $row['category_id'] == $category['id']): ?>
                <tr>
                    <td>
                    <?php 
                        
                        echo $row['name']."<br>";
                        
                        echo "<a href=\"../buy.php?id=". $row['id'] . "\">Buy</a>";
                      
                    ?>
                    </td>
                    <td class="price">
                    <?php 
                        
                        echo '$'.$row['price'];
                        
                    ?>
                    </td>
                    <td>
                    <?php
                        
                        echo "<img width=\"200px\" src=\"/upload/" .$row['image']."?>\"/>";
                      
                    ?>
                    
                    </td>
                    <td class="detail">
                    <?php 
                        
                        echo nl2br($row['detail']);
                        
                    ?>
                    </td>
                </tr>
                <?php endif; ?>
                <?php endforeach;?>
                <!--End - Show list of cars by category-->
              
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

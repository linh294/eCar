<?php
include '../app.php';

$brands = $app->db->get('brands');
$categories = $app->db->get('categories');
$companies=$app->db->get('company');
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Contact Us Page</title>
        <style>
            table
            {
                width:60%;
            }

            table,tr,td{
                border: 1px solid black;
            }
            .minitable{
                width:100%;	
            }
            .bigphoto{
                width:50%;
                text-align: center;
            }
            .test2{
                text-align: right;
                border-color: white;
            }

            .test{
                border-color:white;
            }

            .selling{
                text-align:center;
            }

            .price{
                color:green;

            }

            #footer{
                text-align:center;
                border-collapse: collapse;
                width:100%;
            }

            .header{
                border-collapse: collapse;

            }

            .nav .sub-menu{
                display:none;
            }

            .nav div:hover .sub-menu{
                display:block;
            }
            
            .contactus{
                border-bottom-style:hidden;
                border-right-style:hidden;
            }
            
            .info
            {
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
                <td class="test">You can contact us at the following address:</td>
            </tr>
            <tr>
                <td class="contactus">
                    <div>
                    <span class="info">Address of the Company:</span>
                    <?php
    
                    foreach($companies as $row):
                    echo $row['address'];
                    endforeach;
                    ?>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="contactus">
                    <div>
                        <span class="info">Email:</span>
                    <?php
                    foreach($companies as $row):
                    echo "<a href=\"mailto:".$row['email']."\">".$row['email']."</a>";
                    endforeach;
                    ?>
                        
                    </div>
                </td>
            </tr>
            <tr>
                <td class="contactus">                                                                           
                <br>
                    <img style="width:670px;" src="/upload/<?php echo $row['image']; ?>"/>
                </td>
            </tr>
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
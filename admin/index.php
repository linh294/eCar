<?php 
include '../app.php' ;
include '../login/session.php';

?>

<!DOCTYPE html>

<html>
    <head>
        <title>Simple Sidebar</title>               
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">        
    </head>

    <body>
       <h1>Welcome <?php echo $login_session; ?></h1> 
        <div class="d-flex" id="wrapper">
            <!--Sidebar-->
            <div class="bg-light border-right" id="sidebar-wrapper">
                <div class="sidebar-heading"><b>Menu:</b></div>
                <div class="list-group list-group-flush">
                    <a href="../admin/brands/" class="list-group-item list-group-item-action bg-light">Brands</a>
                    <a href="../admin/cars/" class="list-group-item list-group-item-action bg-light">Cars</a>
                    <a href="../admin/categories/" class="list-group-item list-group-item-action bg-light">Categories</a>
                    <a href="../admin/orderdetail/" class="list-group-item list-group-item-action bg-light">Order Details</a>
                    <a href="../admin/aboutus" class="list-group-item list-group-item-action bg-light">About Us</a>
                    <a href="../admin/contactus" class="list-group-item list-group-item-action bg-light">Contact Us</a>
                    <a href="logout.php" class="list-group-item list-group-item-action bg-light">Log out</a>
               </div>
            </div>


        </div>

       
    </body>
</html>


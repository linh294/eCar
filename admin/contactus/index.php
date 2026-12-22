<?php 
include '../../app.php';
include '../../login/session.php';

$companies = $app->db->get('company');

?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<h1>Admin - Contact Us</h1>

<hr>
<div>
<b>Menu:</b> 
<a href="../brands/">Brands</a> |
<a href="../cars/">Cars</a> |
<a href="../categories/">Categories</a> |
<a href="../orderdetail/">Order Details</a> |
<a href="../aboutus/">About Us</a> |
<a href="../contactus/">Contact Us</a> |
<a href="../logout.php">Log out</a>
</div>
<hr>

<table border=1>
    <tr>
        <th>Address of the company:</th>
        <td>
            <?php
                //???   
                foreach($companies as $row):
                echo $row['address'];
                endforeach;
            ?>
        </td>
        <td>
            <a href="address.php">Edit</a>
        </td>
    </tr>
    
    <tr>
        <th>Email of the company:</th>
        <td>
            <?php
                //???   
                foreach($companies as $row):
                echo $row['email'];
                endforeach;
            ?>
        </td>
        <td>
            <a href="email.php">Edit</a>
        </td>
    </tr>
    
    <tr>
        <th>Image of the company:</th>
        <td>
            <?php
                //???   
                foreach($companies as $row):
                echo "<img src=/upload/".$row['image'];
                endforeach;
            ?>
        </td>
        <td>
            <a href="image.php">Edit</a>
        </td>
    </tr>
</table>

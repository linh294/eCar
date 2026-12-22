<?php 

include '../../app.php' ;

include '../../login/session.php';

$brands = $app->db->get('brands');

?>

<style>
    .delete
    {
        color:red;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<h1>Admin - List of Brands</h1>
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
<a href="insert.php">Insert</a>


<table border=1 class="datatable table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Logo</th>
            <th>Detail</th>
            <th style="text-align:center">Function</th>            
        </tr>
    </thead>    
    <tbody>
     <?php foreach ($brands as $row): ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['name'] ?></td>
            <td style="text-align:center"><img width="200px" src="/upload/<?php echo $row['image']?>" /></td>
            <td><?php echo $row['detail'] ?></td>       
            <td>
                <center>
                <a href="update.php?id=<?php echo $row['id'] ?>">Update</a>  
                <a href="delete.php?id=<?php echo $row['id'] ?>" onclick="return checkDelete()" class="delete">Delete</a>
                </center>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>  
</table>

<script>

$('.datatable').DataTable();
    
    function checkDelete() {

        return confirm('Are you sure you want to delete this brand?');

    }
    
</script>
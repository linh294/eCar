<?php include '../../app.php' ;
include '../../login/session.php';

$cars = $app->db->get('cars');

$brands = $app->db->get('brands');

$categories = $app->db->get('categories');

$listBrand = [];
foreach($brands as $brand)
{
    $listBrand[$brand['id']] = $brand['name'];
}

$listCategory = [];
foreach($categories as $category)
{
    $listBrand[$category['id']] = $category['category'];
}

$listStatus = 
[
    1 => 'New',
    2 => 'Old',    
];


?>

<style>
    .delete
    {
        color: red;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<h1>Admin - List of Cars</h1>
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
		<th>Brand</th>
		<th>Category</th>
		<th>Price</th>
		<th>Image</th>
                <th>Detail</th>
                <th>Status</th>
                <th>Story</th>
                <th style="text-align:center">Function</th>    
	</tr>
    </thead>
    <tbody>
	<?php foreach($cars as $row): ?>
	<tr>
		<td><?php echo $row['id']?></td>
		<td><?php echo $row['name']?></td>
                <td><?php echo $listBrand[$row['brand_id']] ?></td>
                <td><?php echo $listBrand[$row['category_id']]?></td>
                <td><?php echo $row['price']?></td>
               
		<td><img width="200px" src="/upload/<?php echo $row['image']?>" /></td>
                
                <td><?php echo $row['detail']?></td>
                <td><?php echo $listStatus[$row['status']] ?></td>
                <td><?php echo $row['story']?></td>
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

//$('.datatable').DataTable();
$('.datatable').DataTable({
    	pageLength: -1,
	//lengthMenu: [1, 2, 3, 4],
	lengthMenu: [10, 20, 30, 40],
	//lengthChange: false
});
    
    function checkDelete() {

        return confirm('Are you sure you want to delete?');

    }
</script>
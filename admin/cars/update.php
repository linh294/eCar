<?php
        
        include '../../app.php';
        
        
        
      $row = $app->db->rawQueryOne('select * from cars where id = ?',[$_GET['id']]);
       
       $categories = $app->db->get('categories');
       $brands = $app->db->get('brands');
       $cars = $app->db->get('cars');
?>
<html>
    <head>
        <title>Update Car Record</title>
        <style>
            
            table,th,td{
                border-spacing: 0;
                border: 1px solid;
                margin: 5px;
            }
            .textarea
            {
                width:100%;
                height:110px;
            }

        </style>
    </head>
    <body>
<?php

$row = $app->db->rawQueryOne('select * from cars where id = ?', [$_GET['id']]); 


if (filter_input(INPUT_POST, "name")) {
$name = trim($_POST['name'] ?? '');
$brand_id = trim($_POST['brand_id'] ?? '');
$category_id = trim($_POST['category_id'] ?? '');
$price = trim($_POST['price'] ?? '');
$detail = trim($_POST['detail'] ?? '');
$status = trim($_POST['status'] ?? '');
$story = trim($_POST['story'] ?? '');
    // Process copy file upload  


    if(!empty($_FILES['image']['name']))
    {
        $filename = $_FILES['image']['name'] . '_' . date('YmdHis');
        $from = $_FILES['image']['tmp_name'];                        
        $to = $_SERVER['DOCUMENT_ROOT'] . '/upload/' . $filename;                                
        move_uploaded_file($from, $to); 
    }
    else 
    {
        $filename = $row['image'];
    }

    $sql = "UPDATE cars SET name='$name',brand_id='$brand_id',category_id='$category_id',price='$price',image='$filename',detail='$detail',status='$status',story='$story' WHERE id=$row[id];";

    $app->db->rawQuery($sql);
    echo "Record updated successfully";
}

?>

        <form action="" method="POST" enctype="multipart/form-data">
            <table border = 1>
                
                <tr>
                    <th>Name</th>
                    <td><input name="name" type="text" value="<?php echo $row['name'] ?>"></td>
                </tr>
                <tr>
                    <th>Brand</th>
                    
                    <td>
                        <select name="brand_id">
                           <?php foreach($brands as $item): ?>
                            <option value="<?php echo $item['id'] ?>" <?php if($row['brand_id'] == $item['id']) echo 'selected'; ?> ><?php echo $item['name'] ?></option>
                           <?php endforeach; ?>
                       </select>
                    </td>
                    
                </tr>
                <tr>
                    <th>Category</th>
                      
                    <td>
                        <select name="category_id">
                            <?php foreach($categories as $item): ?>
                            <option value="<?php echo $item['id'] ?>" <?php if($row['category_id'] == $item['id']) echo 'selected'; ?>  ><?php echo $item['category'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    
                </tr>
                <tr>
                    <th>Price</th>
                    <td><input name="price" type="number" value="<?php echo $row['price'] ?>"></td>
                </tr>
                <tr>
                    <th>Image</th>
                    <td>
                        <?php if($row['image']): ?>
                            <image style="width:100px;height:100px" src="/upload/<?php echo $row['image'] ?>" />
                        <?php endif; ?>
                        <input name="image" type="file" />
                    </td>
                </tr>
                <tr>
                    <th>Detail</th>
                    <td><textarea name="detail" type="text" class="textarea"><?php echo $row['detail'] ?></textarea></td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <select name="status">
                            <option value="1" <?php if($row['status'] == 1) echo 'selected'; ?> >New</option>
                            <option value="2" <?php if($row['status'] == 2) echo 'selected'; ?> >Old</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Story</th>
                    <td><textarea name="story" type="text" class="textarea"><?php echo $row['story'] ?></textarea></td>
                </tr>
                <tr>
                    <th>Function</th>
                     <td><input type="submit" value="Finish updating"></td>
                </tr>
               
            </table>
        </form>

        <a href="./index.php">Back</a>
        
        

    </body>
</html>

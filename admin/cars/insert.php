<?php include '../../app.php' ?>

<?php

$categories = $app->db->get('categories');
$brands = $app->db->get('brands');

?>

<html>
    <head>
        <title>Insert Record</title>
        <style>
            .textarea
            {
                width:300px;
                height:120px;
            }
        </style>
    </head>
    <body>
        <table>
        <form action="" method="POST" enctype="multipart/form-data">
            <tr><td><label>Name:</label></td><td><input name="name" type="text" required></td></tr>
            <tr><td><label>Brand:</label></td>
                
                <td>
                     <select name="brand_id">
                        <?php foreach($brands as $row): ?>
                        <option value="<?php echo $row['id'] ?>"><?php echo $row['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            
            </tr>
            <tr><td><label>Category:</label></td>
                <td>
                    <select name="category_id">
                        <?php foreach($categories as $row): ?>
                        <option value="<?php echo $row['id'] ?>"><?php echo $row['category'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr><td><label>Price:</label></td><td><input name="price" type="number" required></td></tr>
            <tr><td><label>Image:</label></td>
                <td>
                    
                    <input name="image" type="file" required/>
                </td></tr>
            <tr><td><label>Detail:</label></td><td><textarea name="detail" type="text" required class="textarea"></textarea></td></tr>
            <tr>
                <td><label>Status:</label>
                <td>
                        <select name="status">
                            <option value="1">New</option>
                            <option value="2">Old</option>
                        </select>
                </td>
            </tr>
            <tr><td><label>Story:</label></td><td><textarea name="story" type="text" class="textarea"></textarea></td></tr>
            <tr><td><input type="submit" value="Insert"></td></tr>
        </form>
        
        </table>
        
        <br>
        <a href="index.php">Back</a>
        
        <?php
        if (filter_input(INPUT_POST, "name")) {
$name   = trim($_POST['name'] ?? '');
$brand_id   = trim($_POST['brand_id'] ?? '');
$category_id   = trim($_POST['category_id'] ?? '');
$price   = trim($_POST['price'] ?? '');
$detail   = trim($_POST['detail'] ?? '');
$status   = trim($_POST['status'] ?? '');
$story   = trim($_POST['story'] ?? '');
            // Process copy file upload  
            
            //var_dump($_FILES);die;
            
            $from = $_FILES['image']['tmp_name'];            
            $filename = $_FILES['image']['name'];            
            $to = $_SERVER['DOCUMENT_ROOT'] . '/upload/' . $filename;                                
            move_uploaded_file($from, $to);                                       
            
            $sql = "INSERT INTO cars (name,brand_id,category_id,price,image,detail,status,story)
			VALUES (N'$name','$brand_id','$category_id','$price','$filename','$detail','$status','$story');";
            $app->db->rawQuery($sql);
            
            echo "New record created successfully<br>";

            }
            ?>	
    </body>
</html>
<?php
            include '../../app.php';
            $row = $app->db->rawQueryOne('select * from categories where id = ?',[$_GET['id']]);
?>  
<html>
    <head>
        <title>Update Category Record</title>
        <style>
            
            table,th,td{
                border-spacing: 0;
                border: 1px solid;
                margin: 5px;
            }
            
            .textarea
            {
                width:400px;
                height:400px;
            }
        </style>
    </head>
    <body>
        <?php
            
            if(filter_input(INPUT_POST, "category")){
$category   = trim($_POST['category'] ?? '');
$detail = trim($_POST['detail'] ?? '');
                        $sql ="UPDATE categories SET category='$category',detail='$detail' WHERE id=$row[id];";                                   
                        $app->db->rawQuery($sql);
                echo "Record updated successfully";
            }

        ?>
        
            <form method="POST">
                <table border = 1>
                    <tr>
                        <th>Category</th>
                        <td><input name="category" type="text" value="<?php echo $row['category']?>"></td>
                        
                    </tr>
                    <tr>    
                        <th>Detail</th>
                        <td><textarea name="detail" type="text" class="textarea"><?php echo $row['detail'] ?></textarea></td>
                        
                    </tr>
                        <td><input type="submit" value="Finish updating"></td>
                </table>
            </form>

            <a href="./index.php">Back</a>

    </body>
</html>
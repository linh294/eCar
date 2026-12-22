<?php
        
        include '../../app.php';
     
      $row = $app->db->rawQueryOne('select * from brands where id = ?',[$_GET['id']]);
       
?>
<html>
    <head>
        <title>Update Brand Record</title>
        <style>
            
            table,th,td{
                border-spacing: 0;
                border: 1px solid;
                margin: 5px;
            }
            .textarea{
                height:300px;
                width:100%;
            }
        </style>
    </head>
    <body>
        <form action="" method="POST" enctype="multipart/form-data">
            <table border = 1>
                
                <tr>
                    <th>Name</th>
                    <td><input name="name" type="text" value="<?php echo $row['name'] ?>"></td>
                </tr>
                <tr>
                    <th>Logo</th>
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
                    <th>Function</th>
                     <td><input type="submit" value="Finish updating"></td>
                </tr>
            </table>
        </form>

        <a href="./index.php">Back</a>
        
        <?php
        
        if (filter_input(INPUT_POST, "name")) {  
    $name   = trim($_POST['name'] ?? '');
    $detail = trim($_POST['detail'] ?? '');
      // Process copy file upload  
        if (!empty($_FILES['image']['name'])) 
        {
            
            $filename = $_FILES['image']['name'] . '_' . date('YmdHis');
            $from = $_FILES['image']['tmp_name'];   
            $to = $_SERVER['DOCUMENT_ROOT'] . '/upload/' . $filename;                                
            move_uploaded_file($from, $to); 
        }
        else
        {
            $filename=$row['image'];
        }
          
            $sql = "UPDATE brands SET name='$name',image='$filename',detail='$detail' WHERE id=$row[id];";

            $app->db->rawQuery($sql);
            echo "Record updated successfully";
       }
        
        ?>

    </body>
</html>

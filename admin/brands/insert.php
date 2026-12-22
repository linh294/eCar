<?php 

include '../../app.php';

?>

<html>
    <style>
        .textarea
        {
            height:300px;
            width:100%;
        }
    </style>
    <head>
        <title>Insert Brand Record</title>
    </head>
    <body>
        <table>
        <form action="" method="POST" enctype="multipart/form-data">
            <tr><td><label>Name:</label></td><td><input name="name" type="text" required></td></tr>
           
            <tr>
                <td><label>Logo:</label></td>
                <td>
                    <input name="image" type="file" required/>
                </td>
            </tr>
            <tr><td><label>Detail:</label></td><td><textarea name="detail" type="text" required class="textarea"></textarea></td></tr>
            <tr><td><input type="submit" value="Insert"></td></tr>
        </form>
        </table>
        
        <br>
        <a href="index.php">Back</a>
        
        <?php
        if (filter_input(INPUT_POST, "name")) {
   	    $name   = trim($_POST['name'] ?? '');
   	    $detail = trim($_POST['detail'] ?? '');
            // Process copy file upload  
            
            //var_dump($_FILES);
            
            $from = $_FILES['image']['tmp_name'];            
            $filename = $_FILES['image']['name'];            
            $to = $_SERVER['DOCUMENT_ROOT'] . '/upload/' . $filename;                       
            move_uploaded_file($from, $to);                                       
            
            $sql = "INSERT INTO brands (name,image,detail)
			VALUES (N'$name','$filename','$detail');";
            $app->db->rawQuery($sql);
            
            echo "New record was created successfully<br>";

            }
            ?>	
    </body>
</html>
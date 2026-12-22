<?php
        include '../../app.php';

        $row = $app->db->rawQueryOne('select image from company');
        
?>
<html>
    <head>
        <title>Edit image of the company</title>
        <style>

            table,th,td{
                border: 1px solid;
                margin: 5px;
            }
            .image
            {
                width:400px;
            }
            .choose
            {
                border-right-style:hidden;
            }
            
        </style>
    </head>
    <body>
        <form action="" method="POST" enctype="multipart/form-data" >
            <table border = 1>
                <tr>
                    <th colspan="2">Image of the company</th>  
                </tr>
                <tr>  
                    <td class="choose">Please choose one image here:</td>  
                    <td><input name="image" type="file" required/></td>
                    
                </tr>
                <tr>
                    <td colspan="2"><input type="submit" value="Finish changing image"></td>
                </tr>
            </table>
        </form>

        <a href="./index.php">Back</a>
        
         <?php
         
            if (isset($_FILES['image'])) {
                
               
                 // Process copy file upload  
            
                $from = $_FILES['image']['tmp_name'];            
                $filename = $_FILES['image']['name'];            
                $to = $_SERVER['DOCUMENT_ROOT'] . '/upload/' . $filename;                                
                move_uploaded_file($from, $to);  
                
                $sql = "UPDATE company SET image='$filename';";
                $app->db->rawQuery($sql);
                echo "Image of the company was changed successfully<br>";
            }
        ?>

    </body>
</html>
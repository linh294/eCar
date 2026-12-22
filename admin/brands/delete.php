<?php include '../../app.php' ?>

<html>
    <head>
    </head>
    <body>
        <?php       
$id = (int)($_GET['id'] ?? 0);                                                  
            $sql = "DELETE FROM brands WHERE id=$id";        
            $app->db->rawQuery($sql);    
            echo "Brand was deleted successfully<br>";
            echo "<a href=\"./index.php\">Back</a>";        
        ?>
    </body>	
</html>
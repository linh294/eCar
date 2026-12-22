<?php include '../../app.php' ?>

<html>
    <head>
    </head>
    <body>
        <?php       
$id = (int)($_GET['id'] ?? 0);                                               
            $sql = "DELETE FROM events WHERE id=$id";        
            $app->db->rawQuery($sql);    
            echo "Event was deleted successfully<br>";
            echo "<a href=\"./index.php\">Back</a>";        
        ?>
    </body>	
</html>
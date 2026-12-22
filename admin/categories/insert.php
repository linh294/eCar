<?php include '../../app.php' ?>

<html>
    <head>
        <title>Insert Record</title>
    </head>
    <body>
        <form action="" method="POST">
            <label>Category:</label><input name="category" type="text" required>
            <label>Detail:</label><input name="detail" type="text" required>
            
            <input type="submit" value="Insert">
        </form>
        
        <a href="index.php">Back</a>
        
        <?php
        if (filter_input(INPUT_POST, "category")) {
$category   = trim($_POST['category'] ?? '');
$detail = trim($_POST['detail'] ?? '');
            $sql = "INSERT INTO categories (category, detail)
			VALUES (N'$category', '$detail');";
            $app->db->rawQuery($sql);
            echo "New record created successfully<br>";

            }
            ?>	
    </body>
</html>

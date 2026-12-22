<?php
        include '../../app.php';

        $row = $app->db->rawQueryOne('select email from company');
?>
<html>
    <head>
        <title>Edit email of the company</title>
        <style>

            table,th,td{
                border: 1px solid;
                margin: 5px;
            }
            .email
            {
                width:400px;
            }
        </style>
    </head>
    <body>
        <form method="POST">
            <table border = 1>
                <tr>
                    <th>Email of the company</th>  
                </tr>
                <tr>
                    <td><textarea name="email" class="email" type="text"><?php echo $row['email'] ?></textarea></td>
                </tr>
                <tr>
                    <td><input type="submit" value="Finish editing"></td>
                </tr>
            </table>
        </form>

        <a href="./index.php">Back</a>
        
         <?php
            if (filter_input(INPUT_POST, "email")) {
$email = trim($_POST['email'] ?? '');
                $sql = "UPDATE company SET email='$email';";
                $app->db->rawQuery($sql);
                echo "Email of the company was edited successfully<br>";
            }
        ?>

    </body>
</html>
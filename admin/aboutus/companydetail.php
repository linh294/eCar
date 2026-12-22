<?php
        include '../../app.php';

        $row = $app->db->rawQueryOne('select detail from company');
?>
<html>
    <head>
        <title>Edit details of the company</title>
        <style>

            table,th,td{
                border: 1px solid;
                margin: 5px;
            }
            .companydetail
            {
               width:250%;
               height:200px;
            }
        </style>
    </head>
    <body>
        <form method="POST">
            <table border = 1>
                <tr>
                    <th>Details of the company</th>  
                </tr>
                <tr>
                    <td><textarea name="companydetail" class="companydetail" type="text"><?php echo $row['detail'] ?></textarea></td>
                </tr>
                <tr>
                    <td><input type="submit" value="Finish editing"></td>
                </tr>
            </table>
        </form>

        <a href="./index.php">Back</a>
        
         <?php
            if (filter_input(INPUT_POST, "companydetail")) {
		$companydetail   = trim($_POST['companydetail'] ?? '');
                $sql = "UPDATE company SET detail=?";
                $app->db->rawQuery($sql,[$companydetail]);
                echo "Details of the company was edited successfully<br>";
            }
        ?>

    </body>
</html>
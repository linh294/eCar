<?php
        include '../../app.php';

        $row = $app->db->rawQueryOne('select * from events where id = ?', [$_GET['id']]);
?>
<html>
    <head>
        <title>Update Event</title>
        <style>

            table,th,td{
                border: 1px solid;
                margin: 5px;
            }

        </style>
    </head>
    <body>
        <form method="POST">
            <table border = 1>
                <tr>
                    <th>Date</th>
                    <th>Event</th>
                    <th>Function</th>
                </tr>
                <tr>    
                    <td><input name="date" type="date" value="<?php echo $row['date'] ?>"></td>
                    <td><input name="event" type="text" value="<?php echo $row['event'] ?>"></td>
                    <td><input type="submit" value="Finish updating event"></td>
                </tr>
            </table>
        </form>

        <a href="./index.php">Back</a>
        
         <?php
$event = $_POST['event'] ?? '';
$date = $_POST['date'] ?? '';
            if (filter_input(INPUT_POST, "event")) {
                $sql = "UPDATE events SET date='$date',event='$event' WHERE id=$row[id];";
                $app->db->rawQuery($sql);
                echo "Event was updated successfully<br>";
            }
        ?>
    </body>
</html>
<?php

include '../../app.php';

?>

<html>
    <head>
        <title>Insert Event</title>
    </head>
    <body>
        <form action="" method="POST">
            <label>Date:</label><input name="date" type="date" required>
            <label>Event:</label><input name="event" type="text" required>
            <input type="submit" value="Insert Event">
        </form>

        <a href="index.php">Back</a>

        <?php
$event = $_POST['event'] ?? '';
$date = $_POST['date'] ?? '';
        if ($event) {
            $sql = "INSERT INTO events (date, event) VALUES (?, ?)";
            $app->db->rawQuery($sql, [$date, $event]);
            echo "A new event was created successfully!<br>";
        }
        ?>	
    </body>
</html>

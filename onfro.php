<?php
    $week = array("Monday","Tuesday","Wednesday","Thursday","Friday","Saturday","Sunday");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset= "utf-8">
    <meta name = "viewport" content="width=device-width, initial-scale=1">
    <style>
        <?php include 'css/styles.css';?>
    </style>
    <title>Restart</title>
</head>
<body>
    <p> here are the days of the week! </p>
    <ul>
        <?php     foreach ($week as $day) {
        if ($day === "Saturday" || $day ==="Sunday"){
            echo "$day - walang baon <br>";
        }
        else{
            echo "$day - MAY BAON <br>";
        }
    }?>
    </ul>
    <?php include 'feet.php';?>
</body>
</html>
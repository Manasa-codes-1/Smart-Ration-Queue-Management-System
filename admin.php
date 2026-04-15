<?php
include "connect.php";
if (isset($_POST['reset'])) {

    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y-m-d");

    mysqli_query($conn, "DELETE FROM queue WHERE date='$today'");
    mysqli_query($conn, "UPDATE current_token SET current=1 WHERE id=1");

    echo "<h3 style='color:green; text-align:center;'>Today's Queue Reset Successfully!</h3>";
}

if (isset($_POST['update'])) {
    $current = $_POST['current'];

    $sql = "UPDATE current_token SET current='$current' WHERE id=1";
    mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="style.css">
    </head>

<body>
<h1 style="text-align:center; color:white;">Smart Ration Queue System</h1>
<h2>Admin Panel</h2>

<form method="POST">
    Enter Current Token:
    <input type="number" name="current">
    <input type="submit" name="update" value="Update">
    <input type="submit" name="reset" value="Reset Queue">
</form>


</body>
</html>
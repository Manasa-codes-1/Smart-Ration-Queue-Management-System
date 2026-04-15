<?php
include "connect.php";
$res = mysqli_query($conn, "SELECT current FROM current_token WHERE id=1");
$data = mysqli_fetch_assoc($res);
$current = $data['current'];

echo "<h2>Now Serving Token: $current</h2>";
date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = $_GET['search'];
    $sql = "SELECT * FROM queue WHERE card='$search' AND date='$today'";
} else {
    $sql = "SELECT * FROM queue WHERE date='$today' ORDER BY token ASC";
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Queue List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1 style="text-align:center; color:white;">Smart Ration Queue System</h1>
<h2>📋Queue List</h2>
<form method="GET" style="text-align:center; margin:20px;">
    <input type="text" name="search" placeholder="Enter Ration Card">
    <input type="submit" value="Search">
</form>
<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Card</th>
    <th>Token</th>
    <th>Time Slot</th>
    <th>Status</th>
</tr>
<?php
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['card']."</td>";
    echo "<td>".$row['token']."</td>";
    echo "<td>".$row['time_slot']."</td>";

    // NEW COLUMN (STATUS)
    if ($row['token'] == $current) {
        echo "<td style='color:green;'>Your Turn</td>";
    } elseif ($row['token'] < $current) {
        echo "<td style='color:gray;'>Completed</td>";
    } else {
        echo "<td style='color:red;'>Please Wait</td>";
    }

    echo "</tr>";
}
?>
</table>
</body>
</html>
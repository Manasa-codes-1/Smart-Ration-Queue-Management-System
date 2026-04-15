<?php
include "connect.php";
date_default_timezone_set("Asia/Kolkata");
$today = date("Y-m-d");

$name = $_POST['name'];
$card = $_POST['card'];

// Check duplicate
$check = mysqli_query($conn, "SELECT * FROM queue WHERE card='$card' AND date='$today'");
if (mysqli_num_rows($check) > 0) {

    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Already Registered</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>

    <h1 style='text-align:center; color:white;'>Smart Ration Queue System</h1>

    <div style='width:300px; margin:100px auto; padding:20px; background:white; text-align:center; border-radius:10px; box-shadow:0px 0px 10px gray;'>
        <h2 style='color:red;'>❌ Already Registered</h2>
        <p>This ration card is already in queue.</p>
        <a href='index.html'>
            <button style='padding:10px;'>Go Back</button>
        </a>
    </div>

    </body>
    </html>";

    exit();
}
// STEP 1: Insert
$sql = "INSERT INTO queue (name, card, date)
VALUES ('$name', '$card', '$today')";
mysqli_query($conn, $sql);

// ✅ STEP 2: GET ID IMMEDIATELY (IMPORTANT)
$id = mysqli_insert_id($conn);

// STEP 3: Get token (count)
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM queue WHERE date='$today'");
$row = mysqli_fetch_assoc($result);

$token = $row['total'];

// STEP 4: Calculate time
$hour = 10 + floor(($token - 1) / 5);

if ($hour < 12) {
    $time_slot = $hour . ":00 AM";
} elseif ($hour == 12) {
    $time_slot = "12:00 PM";
} else {
    $time_slot = ($hour - 12) . ":00 PM";
}

// STEP 5: Update using correct ID
mysqli_query($conn, "UPDATE queue SET token='$token', time_slot='$time_slot' WHERE id='$id'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Token Generated</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1 style="text-align:center; color:white;">Smart Ration Queue System</h1>

<div style="
    width: 350px;
    margin: 80px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0px 0px 10px gray;
">

    <h2>✅ Registration Successful</h2>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Ration Card:</strong> <?php echo $card; ?></p>
    <p><strong>Your Token:</strong> <span style="color:green; font-size:20px;"><?php echo $token; ?></span></p>
    <p><strong>Time Slot:</strong> <?php echo $time_slot; ?></p>

    <br>

    <a href="index.html">
        <button style="padding:10px;">Back</button>
    </a>

    <a href="display.php">
        <button style="padding:10px;">View Queue</button>
    </a>

</div>

</body>
</html>
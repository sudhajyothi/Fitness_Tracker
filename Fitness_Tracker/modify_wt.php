<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Modify Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>Modify Data</h1>
</header>
<div class="container">
<form method="post" action="modify_wt.php">
<input type="text" name="trackingid" placeholder="TrackingID"><br>
<input type="text" name="logdate" placeholder="LogDate"><br>
<input type="text" name="weight" placeholder="Weight_kg"><br>
<input type="submit" value="Update" class="button">
</form>
</div>
<footer>
<p>&copy; 2024 SRMAP</p>
</footer>
</body>
</html>
<?php
include 'db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$weighttrackingid = $_POST["trackingid"];
$logdate = $_POST["logdate"];
$weight = $_POST["weight"];
$sql = "UPDATE WeightTracking SET  LogDate='$logdate',
 Weight_Kg ='$weight' WHERE TrackingID='$weighttrackingid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
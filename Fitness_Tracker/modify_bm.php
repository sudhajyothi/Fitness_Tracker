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
<form method="post" action="modify_bm.php">
<input type="text" name=" measurementid" placeholder="MeasurementID"><br>
<input type="text" name="datemeasured" placeholder="DateMeasured"><br>
<input type="text" name="weight_kg" placeholder="Weight_kg"><br>
<input type="text" name="height_cm" placeholder="Height_cm"><br>
<input type="text" name="goalweight" placeholder="GoalWeight"><br>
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
    $measurementid = $_POST["measurementid"];
    $datemeasured = $_POST["datemeasured"];
    $weight_kg= $_POST["weight_kg"];
    $height_cm = $_POST["height_cm"];
    $goalweight = $_POST["goalweight"];
$sql = "UPDATE BodyMeasurements SET DateMeasured='$datemeasured',Weight_kg ='$weight_kg', Height_cm ='$height_cm',GoalWeight ='$goalweight' WHERE  MeasurementID='$measurementid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
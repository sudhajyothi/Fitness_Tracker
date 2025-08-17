<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>Delete Data</h1>
</header>
<div class="container">
<form method="post" action="delete_bm.php">
<input type="text" name="id" placeholder="MeasurementID"><br>
<input type="submit" value="Delete" class="button">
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
$id = $_POST["id"];
$sql = "DELETE FROM BodyMeasurements WHERE MeasurementID='$id'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record deleted successfully</center></h1>";
} else {
echo "<center><h1>Error deleting record: </center></h1>" . $conn->error;
}
}
$conn->close();
?>
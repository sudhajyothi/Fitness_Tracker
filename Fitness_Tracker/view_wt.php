
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
<h1>View Data</h1>
</header>
<div class="container">
<!-- No form required for viewing data -->
</div>
<footer>
<p>&copy; 2024 SRMAP</p>
</footer>
</body>
</html>
<?php
include 'db.php';
echo "<h2>Body Measurements </h2>";
$sql = "SELECT * FROM bodymeasurements";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>MeasurementID</th><th>UserID</th><th>DateMeasured</th><th>Weight_Kg</th><th>Height_cm</th><th>GoalWeight</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["MeasurementID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["DateMeasured"] . "</td><td>" . $row["Weight_Kg"] ."</td><td>" . $row["Height_cm"] ."</td><td>" . $row["GoalWeight"] ."</td></tr>" ;
}
echo "</table>";
$conn->close();
?>
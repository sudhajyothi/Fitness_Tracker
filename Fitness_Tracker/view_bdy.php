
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
echo "<h2>Weight Tracking</h2>";
$sql = "SELECT * FROM weighttracking";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>Tracking ID</th><th>UserID</th><th>Log Date</th><th>Weight_Kg</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["TrackingID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["LogDate"] . "</td><td>" . $row["Weight_Kg"] ."</td></tr>" ;
}
echo "</table>";
$conn->close();
?>
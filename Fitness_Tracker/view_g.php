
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
<h1>Goals Data</h1>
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
echo "<h2>Goals Data</h2>";
$sql = "SELECT * FROM goals";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>GoalID</th><th>UserID</th><th>Goal Type</th><th>Target Value</th><th>Start Date</th><th>End Date</th><th>Achieved</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["GoalID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["GoalType"] . "</td><td>" . $row["TargetValue"] .
"</td><td>" . $row["StartDate"] . "</td><td>" . $row["EndDate"] .
"</td><td>" . $row["Achieved"] .
"</td></tr>";
}
echo "</table>";
$conn->close();
?>
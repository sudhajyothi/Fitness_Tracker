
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
echo "<h2>User Activities</h2>";
$sql = "SELECT * FROM useractivities";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>ActivityID</th><th>UserID</th><th>Activity Date</th><th>Activity Type</th><th>Amount Consumed</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["ActivityID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["ActivityDate"] . "</td><td>" . $row["ActivityType"] ."</td><td>" . $row["AmountConsumed"] ."</td></tr>" ;
}
echo "</table>";
$conn->close();
?>
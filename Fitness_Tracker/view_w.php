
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
echo "<h2>Workouts Data</h2>";
$sql = "SELECT * FROM workouts";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>WorkoutID</th><th>UserId</th><th>WorkoutDate</th><th>WorkoutType</th><th>Duration Minutes</th><th>CaloriesBurned</th><th>Distance</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["WorkoutID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["WorkoutDate"] . "</td><td>" . $row["WorkoutType"] .
"</td><td>" . $row["DurationMinutes"] . "</td><td>" . $row["CaloriesBurned"] .
"</td><td>" . $row["Distance"] .
"</td></tr>";
}
echo "</table>";
$conn->close();
?>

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
echo "<h2>Users</h2>";
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Age</th><th>Height_cm</th><th>Weight_cm</th><th>ActivityLevel</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["UserID"] . "</td><td>" . $row["Username"] .
"</td><td>" . $row["Email"] . "</td><td>" . $row["Age"] .
"</td><td>" . $row["Height_cm"] . "</td><td>" . $row["Weight_Kg"] .
"</td><td>" . $row["ActivityLevel"] .
"</td></tr>";
}
echo "</table>";
$conn->close();
?>
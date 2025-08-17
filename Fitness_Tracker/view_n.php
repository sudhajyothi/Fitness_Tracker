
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
echo "<h2> Nutrition Data</h2>";
$sql = "SELECT * FROM nutrition";
$result = $conn->query($sql);
echo "<table>";
echo "<tr><th>NutritionID</th><th>UserID</th><th>Log Date</th><th>Meal Type</th><th>Food Item</th><th>Calories Consumed</th><th>Protein</th><th>Carbohydrates</th><th>Fat</th></tr>";
while($row = $result->fetch_assoc()) {
echo "<tr><td>" . $row["NutritionID"] . "</td><td>" . $row["UserID"] .
"</td><td>" . $row["LogDate"] . "</td><td>" . $row["MealType"] .
"</td><td>" . $row["FoodItem"] . "</td><td>" . $row["CaloriesConsumed"] .
"</td><td>" . $row["Protein"] .
"</td><td>" . $row["Carbohydrates"] .
"</td><td>" . $row["Fat"] .
"</td></tr>";
}
echo "</table>";
$conn->close();
?>
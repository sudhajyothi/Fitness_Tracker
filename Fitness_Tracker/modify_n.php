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
<form method="post" action="modify_n.php">
<input type="text" name="nutritionid" placeholder="NutritionID"><br>
<input type="text" name="logdate" placeholder="LogDate"><br>
<input type="text" name="mealtype" placeholder="MealType"><br>
<input type="text" name="fooditem" placeholder="FoodItem"><br>
<input type="text" name="caloriesconsumed" placeholder="CaloriesConsumed"><br>
<input type="text" name="protein" placeholder="Protein"><br>
<input type="text" name="carbohydrates" placeholder="Carbohydrates"><br>
<input type="text" name="  fat" placeholder="  Fat"><br>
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
    $nutritionid = $_POST["nutritionid"];
    $logdate= $_POST["logdate"];
    $mealtype = $_POST["mealtype"];
    $fooditem = $_POST["fooditem"];
    $caloriesconsumed = $_POST["caloriesconsumed"];
    $protein = $_POST["protein"];
    $carbohydrates = $_POST["carbohydrates"];
    $fat = $_POST["fat"];
$sql = "UPDATE Nutrition SET LogDate ='$logdate',
MealType='$mealtype', FoodItem ='$fooditem',CaloriesConsumed ='$caloriesconsumed',Protein ='$protein',Carbohydrates ='$carbohydrates',Fat ='$fat' WHERE NutritionID='$nutritionid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
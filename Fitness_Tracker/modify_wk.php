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
<form method="post" action="modify_wk.php">
<input type="text" name="workoutId" placeholder="WorkoutID"><br>
<input type="text" name="Workouttype" placeholder="WorkoutType"><br>
<input type="text" name="WorkoutDate" placeholder="Workout Date"><br>
<input type="text" name="Duration" placeholder="DurationMinutes"><br>
<input type="text" name="CaloriesBurned" placeholder="CaloriesBurned"><br>
<input type="text" name="distance" placeholder="Distance"><br>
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
    $workoutid = $_POST["workoutId"];
    $workouttype= $_POST["Workouttype"];
    $workoutdate= $_POST["WorkoutDate"];
    $duration = $_POST["Duration"];
    $caloriesburned = $_POST["CaloriesBurned"];
    $distance = $_POST["distance"];
$sql = "UPDATE Workouts SET WorkoutType ='$workouttype',WorkoutDate ='$workoutdate',
DurationMinutes='$duration', CaloriesBurned ='$caloriesburned', Distance='$distance' WHERE WorkoutID='$workoutid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
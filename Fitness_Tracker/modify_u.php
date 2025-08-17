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
<form method="post" action="modify_u.php">
<input type="text" name="userid" placeholder="UserID"><br>
<input type="text" name="username" placeholder="UserName"><br>
<input type="text" name="email" placeholder="Email"><br>
<input type="text" name="age" placeholder="Age"><br>
<input type="text" name="height" placeholder="Height_cm"><br>
<input type="text" name="weight" placeholder="Weight_kg"><br>
<input type="text" name="activitylevel" placeholder="ActivityLevel"><br>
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
$userid = $_POST["userid"];
$username = $_POST["username"];
$email = $_POST["email"];
$age = $_POST["age"];
$height = $_POST["height"];
$weight = $_POST["weight"];
$activitylevel = $_POST["activitylevel"];
$sql = "UPDATE users SET Username='$username', Email='$email',Age='$age',
Height_cm='$height', Weight_Kg ='$weight' WHERE UserID='$userid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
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
<form method="post" action="modify_ua.php">
<input type="text" name="activityid" placeholder="ActivityID"><br>
<input type="text" name="activitydate" placeholder="ActivityDate"><br>
<input type="text" name="activitytype" placeholder="ActivityType"><br>
<input type="text" name="amountconsumed" placeholder="AmountConsumed"><br>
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
    $activityid = $_POST["activityid"];
    $activitydate = $_POST["activitydate"];
    $activitytype= $_POST["activitytype"];
    $amountconsumed = $_POST["amountconsumed"];
$sql = "UPDATE  UserActivities SET ActivityDate='$activitydate', ActivityType ='$activitytype', AmountConsumed ='$amountconsumed' WHERE  ActivityID='$activityid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
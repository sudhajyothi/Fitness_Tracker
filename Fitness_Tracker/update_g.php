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
<form method="post" action="update_g.php">
<input type="text" name=" goaliD" placeholder="  GoalID"><br>
<input type="text" name="goaltype" placeholder="GoalType"><br>
<input type="text" name="targetvalue" placeholder="TargetValue"><br>
<input type="text" name=" startdate" placeholder="StartDate"><br>
<input type="text" name="enddate" placeholder="EndDate"><br>
<input type="text" name="achieved" placeholder="Achieved "><br>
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
    $goalid = $_POST["goaliD"];
    $goaltype = $_POST["goaltype"];
    $targetvalue= $_POST["targetvalue"];
    $startdate = $_POST["startdate"];
    $enddate = $_POST["enddate"];
    $achieved  = $_POST["achieved"];
$sql = "UPDATE Goals SET GoalType='$goaltype',TargetValue ='$targetvalue', StartDate ='$startdate',  EndDate ='$enddate',Achieved  ='$achieved' WHERE  GoalID='$goalid'";
if ($conn->query($sql) === TRUE) {
echo "<center><h1>Record updated successfully</h1></center>";
} else {
echo "<h1><center>Error updating record: </h1></center>" . $conn->error;
}
}
$conn->close();
?>
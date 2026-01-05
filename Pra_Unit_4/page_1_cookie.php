<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="get" method="page2_cookie.php">
   Enter name:<input type="text" name="name">
   Enter age:<input type="text" name="age">
   <input type="submit" name="submit">	
</form>	
</body>
</html>
<?php


$name=$_GET['name'];
$age=$_GET['age'];
echo "Name ".$name." Age ".$age;
?>
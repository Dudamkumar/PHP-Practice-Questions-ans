<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>This is the cookeie</title>
</head>
<body>
<form method="post">
	Enter username:<input type="text" name="username">
	<input type="submit" name="submit">
</form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$username=$_POST['username'];
	setcookie("user",$username,time()+30);
	echo "Cookie has been set".$_COOKIE['user'];
}
else{
	echo"No username provided";
}
?>
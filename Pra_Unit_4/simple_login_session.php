<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login page</title>
</head>
<body>
<form method="post">
	Enter username:<input type="text" name="username">
	<input type="submit" name="submit">
</form>	
</body>
</html>
<?php

session_start();
if(isset($_POST['submit'])){
	$name=$_POST['username'];
	$_SESSION['name']=$name;

	echo "Session successfully started";
	header("location:welcome.php");
}

?>
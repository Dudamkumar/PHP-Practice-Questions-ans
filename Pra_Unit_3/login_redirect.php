<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form action="protected_page.php" method="post">
UserName:<input type="text" name="username"><br>
	Password:<input type="Password" name="password"><br>
	<input type="submit" name="submit">
</form>
</body>
</html>
<?php
 session_start();
 if(isset($_POST['submit'])){
 if($_POST['username']=='kumar' && $_POST['password']=='123'){
 	$_SESSION['user']='admin';
 	header("Location:dashboard.php");
 	exit();
 }
 else{
 	echo "Invalid Login";
 }
 }
 ?>

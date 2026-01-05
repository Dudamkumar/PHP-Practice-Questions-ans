<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Session program</title>
</head>
<body>
<form method="post">
Enter user name:<input type="text" name="user">
<input type="submit" name="submit">
</form>
</body>
</html>
<?php
 session_start();
if(isset($_POST['submit'])){
$name=$_POST['user'];
 $_SESSION['name']=$name;
if(isset($_SESSION['name'])){
	echo "Session started sucessfully !!!";
}
}
?>
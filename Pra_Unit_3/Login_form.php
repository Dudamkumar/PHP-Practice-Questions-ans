<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login Form</title>
</head>
<body>
<form method="post">
User name:<input type="text" name="username"><br>
Password :<input type="Password" name="password"><br>
<input type="submit" name="submit">
</form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
$uname=$_POST['username'];
echo "Welcome to".$uname;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
  <form method="post">
  Enter name:<input type="text" name="name">
  Enter email:<input type="text" name="email">
  <input type="submit" name="submit">
  </form>
</body>
</html>

<?php
session_start();
if(isset($_POST['submit'])){
$name=$_POST['name'];
$email=$_POST['email'];
$_SESSION['name']=$name;
$_SESSION['email']=$email;

if(isset($_SESSION['name'])&& isset($_SESSION['email'])){
	echo "Session started successfully !!!";
}
else{
	echo "Session not started";
}
}
?>
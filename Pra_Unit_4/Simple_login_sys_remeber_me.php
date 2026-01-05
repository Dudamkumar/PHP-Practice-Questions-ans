<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="POST">
	<h1>This is the Rember me login system program</h1>
Enter username:<input type="text" name="username">
Enter password:<input type="password" name="password">
<input type="submit" name="submit" value="Sign-IN">
<!----fdfd-->
<input type="submit" name="Cookie" value="Cookie">
<input type="submit" name="DeleteCookie" value="DeleteCookie">
</form>
</body>
</html>
<?php
session_start();

//click then store in session variable
if(isset($_POST['submit'])){
	$name=$_POST['username'];
	$pass=$_POST['password'];
  $_SESSION['name']=$name;
  $_SESSION['pass']=$pass;
  echo "Seesion is started ".$_SESSION['name']." ".$_SESSION['pass']."<br>";
  header('Location:welcome.php');
}
//rember me statements
if(isset($_POST['Cookie'])){
	setcookie('RememberMe',"Remember",time()+3600);
	echo "Cookieset ".$_COOKIE['RememberMe'];
}
if(isset($_POST['DeleteCookie'])){
	echo "Deleted cookies".$_COOKIE['RememberMe'];
	setcookie('RememberMe',"Remember",time()-3600);
}
?>
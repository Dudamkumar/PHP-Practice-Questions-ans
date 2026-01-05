<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Useremail</title>
</head>
<body>
<form method="post">
	Enter useremail:<input type="email" name="useremail">
	<input type="submit" name="SetEmail" value="SetEmail">
	<input type="submit" name="DeleteEmail" value="DeleteEmail">
</form>
</body>
</html>
<?php
if(isset($_POST['SetEmail'])){
   $email=$_POST['useremail'];
	setcookie("eid",$email,time()+10);
	echo "Cookie ".$_COOKIE['eid'];
}
if(isset($_POST['DeleteEmail'])){
	$email=$_POST['useremail'];
   	echo "Cookies has been deleted".$_COOKIE['eid'];
	setcookie("eid",$email,time()-10);

}
?>
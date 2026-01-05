<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>This is the COLOR cookies</title>
</head>
<body>
<form method="post">
	What want Your Faviorate Color<input type="text" name="color">
	<input type="submit" name="SetCookie" value="SetCookie">
	<input type="submit" name="DeleteCookie" value="DeleteCookie"> 
</form>
</body>
</html>

<?php
if(isset($_POST['SetCookie'])){

	$color=$_POST['color'];
	setcookie("colorid",$color,time()+10);
	if(isset($_COOKIE['colorid'])){
		echo $_COOKIE['colorid'];
	}
}
if(isset($_POST['DeleteCookie'])){
	$color=$_POST['color'];
	echo "Cookie is deleted".$_COOKIE['colorid'];
	setcookie("colorid",$color,time()-10);

}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="post">
	<input type="hidden" name="hidden" value="session_123"><br>
	<input type="submit" name="submit">
</form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$hidden=$_POST['hidden'];
	echo "Session Info".$hidden;
}
?>
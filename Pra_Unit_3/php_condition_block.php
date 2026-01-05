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
	<input type="submit" name="submit">
</form>
<?php

if(isset($_POST['submit'])){
	echo $_POST['name'];
}
?>
</body>
</html>
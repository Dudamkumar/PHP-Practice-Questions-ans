<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="Post">
Enter name:<input type="text" name="name">
<input type="submit" name="submit">
</form>
<form method="get">
	Enter data:<input type="text" name="data">
	<input type="submit" name="submit1">
</form>
</body>
</html>
<?php
if(isset($_REQUEST['submit'])){
	$name=$_REQUEST['name'];

	echo $name;
}
if(isset($_REQUEST['submit1'])){
	$data=$_REQUEST['data'];

	echo $data;
}
?>
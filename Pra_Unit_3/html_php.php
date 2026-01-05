<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Combines the html and php</title>
</head>
<body>
<form method="post">
	Enter Your Name:<input type="text" name="name"><br>
	<input type="submit" name="submit">
</form>
</body>
</html>

<?php
if(isset($_POST['submit'])){
	echo "Hello,".($_POST['name']);
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Search box</title>
</head>
<body>
	<form action="Unit-III_4.php" method="get">
	Search box<input type="text" name="keyword">
		<input type="submit" name="submit">
	</form>

</body>
</html>
<?php
if(isset($_GET['submit'])){
	$url=$_GET['keyword'];
  echo "You Are searched $url";
}
?>
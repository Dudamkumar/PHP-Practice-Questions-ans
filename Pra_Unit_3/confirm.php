
<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<script>
	// var xyz=()=>{
  //  alert("Enter the username and pass for logging");
	// }
	// xyz();
	</script>
<link rel="stylesheet" type="text/css" href="style2.css">
</head>
<body>
<form method="post">
	<!--required-->
	Enter name:<input type="text" name="name" minlength="6"       maxlength="8"   required>
	<br>
	Enter email:<input type="email" name="email" required>
	<input type="submit" name="Sign-IN">
</form>
</body>
</html>
<?php
session_start();
$conn=mysqli_connect("localhost","root","","student_db");
if(isset($_SESSION['SID'])){
if(isset($_POST['Sign-IN']))
{
$name=$_POST['name'];
$email=$_POST['email'];
$q="select name,email from student";
$res=$conn->query($q);
while($res->num_rows>0){
	$row=$res->fetch_row();
	if($row[0]==$name && $row[1]==$email){
	header('location:welcome2.php');
}
else{
	echo "Your are not authicated";
}
}
}
}
else{
  header('location:Unit-III_17.html');
}
?>
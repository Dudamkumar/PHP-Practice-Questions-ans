
<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Form Validation</title>
</head>
<body>
<form  method="post"> 
	UserName:<input type="text" name="username"><br>
	Password:<input type="Password" name="password"><br>
	Email:<input type="email" name="email"><br>
	Age:<input type="number" name="age"><br>
	<input type="submit" name="submit">
</form>
</body>
</html>
<?php
if(isset($_POST['submit'])){
	$username=$_POST['username'];
	$password=$_POST['password'];
	$email=$_POST['email'];
	$age=$_POST['age'];
	//all emptry or not check
	if(empty($username) || empty($password) || empty($email) ||empty($age)){
		echo "Enter ALL field details<br>";
	}
	//emaail check
	if(!empty($email)){
		$emailpatter='/^[a-zA-Z0-9.%+\-]+@[a-zA-Z0-9]+\.[a-zA-Z]{2,4}$/';
		if(preg_match($emailpatter, $email)){
	echo "Email address is valid<br>";
		}
	else{
	echo"Email address is not valid<br>";
  	}
	}
	//password check
	
	if(!empty($password)&&strlen($password)>=6){
    
       echo "password valid<br>";
	}
	else{
		echo "not password valid<br>";
	}
	//age check
	if(!empty($age)&&($age >=18 && $age<=60)){
       echo "age valid";
	}
	else{
		echo "not age valid";
	}
}
?>
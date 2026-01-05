<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
<form method="POST">
	<p>DB Operations </p>
	<label>Enter the Stuid:<input type="text" name="studid"></label><br><br>
		<label>Enter the Studname:<input type="text" name="studname"></label><br><br>
			<label>Enter the Studmobile:<input type="text" name="studmobile"></label>
			<select name="select" >
				<option></option>
				<option value="add">ADD</option>
				<option value="update">Update</option>
				<option value="search">Search</option>
				<option value="delete">Delete</option>
			</select>
			<input type="submit" name="submit"><br>
			<input type="submit" name="totalrows" value="totalrows">
</form>
</body>
</html>
<?php
$server = "localhost";
$user = "root";
$pass = "";
$dbname = "phpdb";
$con =  mysqli_connect($server, $user, $pass, $dbname);

if($con){
// $q="create table student(studid int,studname varchar(20),Studmobile int)";
// $con->query($q);

if(isset($_POST['submit'])){
	$studid=$_POST['studid'];
$studname=$_POST['studname'];
$studmobile=$_POST['studmobile'];
$select=$_POST['select'];
	if($select=="add"){
		$q="insert into student values($studid,'$studname',$studmobile)";
		if($con->query($q)){
			echo"The insertd values";
		}
		else {
			echo"The value not insertd";
		}
	}
	 if($select=="update"){
		$q="update student set studname='$studname',studmobile=$studmobile where studid=$studid";
		if($con->query($q)){
			echo"The updated values";
		}
		else {
			echo"The value not updated";
		}
	}
	 else if($select=="search"){
		$q="select *from student where studid=$studid";
		
		if($result=$con->query($q)){
			$row=$result->fetch_assoc();
			if($result->num_rows>0){

				echo "<table border=1>
                   <tr>
                   <th>Studid</th>
                   <th>Studname</th>
                   <th>Studmobile</th>
                   </tr>
                   <tr>
                   <td>{$row['studid']}</td>
                   <td>{$row['studname']}</td>
                   <td>{$row['studmobile']}</td>
                   </tr>
				";
				echo "<table>";
		}
		}
		else {
			echo"The value not searched";
		}

		}
	}
	 if($select=="delete"){
		$q="delete from student where studid=$studid";
		if($con->query($q)){
			echo"The delete values";
		}
		else {
			echo"The value not delete";
		}
	}
}
//
if(isset($_POST['totalrows'])){
	$s="select *From student";

	$cnt=mysqli_num_rows($con->query($s));
	echo $cnt;
}
?>

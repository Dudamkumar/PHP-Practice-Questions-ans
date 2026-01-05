<?php
$server="localhost";
$user="root";
$pass="";
$db="student_db";
$conn=mysqli_connect($server,$user,$pass,$db,3307);
if($conn){
	echo "Connected the database";
	// $q="create database student_db";
	// if($conn->query($q)){
	// 	echo "DB created";
	// }
	// else{
	// 	echo "DB not Created"
	// }
	$q="create table students(id int,name varchar(20),email varchar(20),age int)";
	if($conn->query($q)){
		echo "Table created";

	}
	else
	{
		echo "Table not created";
	}
}
else{
	echo "Connection Failed";
}
?>
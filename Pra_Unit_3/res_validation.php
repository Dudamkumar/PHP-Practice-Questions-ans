
<?php
$server="localhost";
$user="root";
$pass="";
$db="student_db";
$conn=mysqli_connect($server,$user,$pass,$db);
session_start();
$_SESSION['SID']="SID";
if(isset($_POST['submit'])){
	$name=$_POST['name'];
	$email=$_POST['email'];
	$age=$_POST['age'];
	$gender=$_POST['gender'];
	$course=$_POST['course'];
	$id=$_POST['hidden'];
	$select=$_POST['select'];
//Insert operation
if ($select=="Insert"){
	if(!empty($name || $email || $age || $gender || $course)){
    $sql="insert into student(name,email,age,gender,course) values('$name','$email',$age,'$gender','$course')";
    $conn->query($sql);
    if($conn){
    	echo "Inserted";
    }
    else{
    	echo "Not inserted";
    }
}

}
//Read operation
if($select=="Read") {
  $sql="select name,email,age,gender,course from student";	
  $result=$conn->query($sql);
  if($result->num_rows>0){
  	$row=$result->fetch_row();
  	echo "Displayed Data";
   echo "<table border=1>
       <tr>
       <th>Name</th>
       <th>Email</th>
       <th>Age</th>
       <th>Gender</th>
       <th>Course</th>
        </tr>
        <tr>
        <td>$row[0]</td>
        <td>$row[1]</td>
        <td>$row[2]</td>
        <td>$row[3]</td>
        <td>$row[4]</td>
        </tr>
      </table>";
  }
  else{
  	echo "Not data";
  }
  	}
 //Update operation
if ($select=="Update") {
	$sql="update student set email='$email',age=$age,gender='$gender',course='$course' where name='$name'";
	if($conn->query($sql)){
		echo "Updated";
	}
	else{
		echo "Not updated";
	}
}
//Delete operation
if ($select=="Delete") {
	$sql="delete from student where id='$id'";
	if($conn->query($sql)){
		echo "Deleted";
	}
	else{
		echo "Not deleted";
	}
}
}
//registration btn click redirect
if(isset($_POST['res']))
{
	if(isset($_SESSION['SID'])){
	header("location:confirm.php");
}
}
?>
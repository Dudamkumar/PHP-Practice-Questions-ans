<?php
if(isset($_POST['Fill_Up'])){
	$name=$_POST['name'];
	$pass=$_POST['Password'];
	$gender=$_POST['Gender'];
	$r=$_POST['Hobbies'];
	$country=$_POST['Country'];	
	echo "Student Registration Form";
	echo "<table border=1>
		<tr>
		<th>Registration Form</th>
		</tr>
		<tr>
		<th>Name</th>
		<th>Pass</th>
		<th>Gender</th>
		<th>Hobbies
		</th>
		<th>Country</th>
		</tr>
		<tr>
		<td>$name</td>
		<td>$pass</td>
		<td>$gender</td>
		<td>$r</td>
		<td>$country</td>

		</tr>
	     </table>";
}
?>
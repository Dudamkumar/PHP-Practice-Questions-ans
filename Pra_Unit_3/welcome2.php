
<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>File uploda</title>
<link rel="stylesheet" type="text/css" href="style3.css">
</head>
<body>
	<h1>This is the welcome page</h1>
<form method="post" enctype="multipart/form-data">
	please selecte the file<input type="file" name="fileinput">
	<input type="submit" name="submit" value="Upload Your image"><br>
	<p>Number of students</p>
	<input type="submit" name="Studcount" value="Check HOW Students Registered">
</form>
</body>
</html>
<?php	
$target_dir = "uploads/";
session_start();
if($_SESSION['SID'])
{
if(isset($_FILES['fileinput'])){
    $filename = basename($_FILES['fileinput']['name']);
    $target_file = $target_dir . $filename;
    $imageFile_Type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if($imageFile_Type == "jpeg" || $imageFile_Type == "jpg" || $imageFile_Type == "png" || $imageFile_Type == "gif"){
        if(move_uploaded_file($_FILES['fileinput']['tmp_name'], $target_file)){
            echo "File uploaded";
            echo "<img src='$target_file' alt='upload image' style='max-width:500px'>";
        } else {
            echo "File not support";
        }
    } else {
        echo "Supported file type is not provided<br>";
    }
}  

//Student counts
if(isset($_POST['Studcount'])){
	$conn=mysqli_connect("localhost","root","","student_db");
	$r="select *from student";
    $out=$conn->query($r);
	$cnt=mysqli_num_rows($out);
	echo "<p>Number of students registred is $cnt</p>";
}
//
//Lagout system
	echo "<h4><b>Notice</b></h4>If you want to Lagout click the link<br><br>";
	echo "<button>";
		echo "<a href='session_delete.php'>
  Lagout
	</a>";
	echo "</button";
//}
}
else{
	header("location:Registration_validations.html")
}
?>
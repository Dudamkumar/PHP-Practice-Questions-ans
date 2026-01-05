<?php
// echo "This is welcome page.<br>";
// echo "If you want to Lagout the click the link given below.<br>";
// echo "<a href='Unit-IV_8(2).php'>Lagout</a>";
//here provided the same link for the other webpage
session_start();
if(!isset($_SESSION['name'])){
	header('Location:Unit-IV_11.php');
	exit();
}
echo "<h1>This is welcome page.</h1><br>";
echo "<b>Note:</b>If you want to Lagout the click the link given below.<br>";
echo "<a href='session_delete.php'>Lagout</a>";

?>
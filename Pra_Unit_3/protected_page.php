<?php
 session_start();
 if(!isset($_SESSION['user'])){
 	header("Location:Unit-III_10.php");
 	exit();
 }

?>
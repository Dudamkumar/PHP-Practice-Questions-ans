<?php
// session_start();
// if(!isset($_SESSION['name'])){
// 	session_unset();
// 	session_destroy();
// }
// else{
// 	header("location:Unit-IV_8.php");
// }
//other webpage labout through delete
session_start();
if(!isset($_SESSION['name'])&&isset($_SESSION['pass'])){
	session_unset();
	session_destroy();
}
else{
	header("location:Unit-IV_11.php");
}
////////////////////////////////

// if(!isset($_SESSION['SID'])){
//     header('location:Unit-III_17.html');
 
// }
// else{
//    	session_unset();
// 	session_destroy();	
// }
?>
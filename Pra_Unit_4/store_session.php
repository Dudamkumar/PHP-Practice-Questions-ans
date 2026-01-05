<?php
session_start();
$data=$_SESSION['name']="Alice";
echo "<a href='Unit-IV_9(2).php?SID=$data'>Visit to next</a>";
?>
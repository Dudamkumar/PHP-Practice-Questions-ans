<?php

session_start();
$_SESSION['name']="xyz";
$_SESSION['email']="xyz457458@gmail.com";

$arr=array("n1"=>$_SESSION['name'],"n2"=>$_SESSION['email']);
$encode=serialize($arr);
echo "<pre>";
print_r($encode);
echo "</pre>";

$decode=unserialize($encode);
echo "<pre>";
print_r($decode);
echo "</pre>";

?>
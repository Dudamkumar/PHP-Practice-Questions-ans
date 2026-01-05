<?php

$str="Hello World";
$cnt=strlen($str);
$strsub=substr($str,3);
$reveser=strrev($str);
$strposition=strpos($str,' ');
$strreplace=str_replace('H', 'B', $str);
echo  $str."<br>";
echo $cnt."<br>";
echo $strsub."<br>";
echo "$reveser<br>";
echo "$strposition <br>";
echo "$strreplace <br>";
?>
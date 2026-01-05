#string inbuilt functions
<?php
#str functions
$str="Hello";
$cnt=strlen($str);
echo $cnt."<br>";
echo strtolower($str)."<br>";
echo strtoupper($str)."<br>";
$substr=substr($str, 2);
echo $substr."<br>";
echo str_replace('e', 'E', $str)."<br>";
echo strpos($str,'H')."<br>";
?>
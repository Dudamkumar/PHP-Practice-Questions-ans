<?php

$str="Aabcd";
$pattern="/^[A-D]+[a-d]/";
$str2= preg_match($pattern, $str);
echo $str2;
?>
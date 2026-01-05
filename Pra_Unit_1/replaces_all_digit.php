<?php
$str="123456";
$pattern="/[1-5]/";
$str=preg_replace($pattern, '#',$str);
echo $str;
?>
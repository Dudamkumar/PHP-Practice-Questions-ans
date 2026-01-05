#array inbuilt functions
//array_sum(),sort(),in_array(),count(),array_reverse()

<?php
$xyz=array(10,20,30,40);
$sum=array_sum($xyz);
rsort($xyz);
$ans=is_array($xyz);
$cnt=count($xyz);
$reverse=array_reverse($xyz);
echo $sum."<br>";
echo "<pre>";
print_r($xyz);
echo "</pre>";
echo $ans."<br>";
echo $cnt."<br>";
echo $sum."<br>";
echo "<pre>";
print_r($reverse);
echo "</pre>";
?>
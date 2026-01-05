<?php

$student=array(1=>array(99,98,97),
			2=>array(100,99.99,100)

			);
// $student=array(99,98,939,33);
$minvalue[]=min($student[1]);
$minvalue[]=min($student[2]);
$maxvalue[]=max($student[1]);
$maxvalue[]=max($student[2]);
echo "<pre>";
print_r($minvalue);
echo"</pre>";
echo "<pre>";
print_r($maxvalue);
echo"</pre>";
$cnt=count($student[1])+count($student[2]);
echo $cnt;
$sum=array_sum($student[1])+array_sum($student[2]);
echo $sum."<br>";
$avg=(int)$sum/6;
echo $avg;
?>
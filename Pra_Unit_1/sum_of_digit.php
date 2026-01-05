<?php

$n=144;
$sum=0;
$r;
while ($n!=0) {
	$r=(int)$n%10;
	$sum+=$r;
	$n=(int)$n/10;
	}
	echo "Sum of digits is".$sum;
?>
<?php

$fact=1;
$n=9;
$i=1;
do {
	$fact=$fact*$i;
	$i++;
} while ($i<=$n);
echo "Factorial".$fact;
?>
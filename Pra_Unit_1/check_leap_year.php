<?php

$year=100;
if(($year%4==0 && $year%100!=0)|| $year%400==0){
	print("The year is leap");
}
else{
	printf("The year is not leap");
}
?>
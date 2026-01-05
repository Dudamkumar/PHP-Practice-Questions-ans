<?php

$arr=array("n1"=>10,"n2"=>20,"n3"=>30,"n4"=>40,"n5"=>50);
$option=4;
switch ($option) {
	case 1:
		echo "<pre>";
		print_r($arr);
		echo"</pre>";
		break;
	case 2:
		$max=max($arr);
		echo $max;
		break;
	case 3:
		$min=min($arr);
		echo $min;
	case 4:
		exit(0);
	default:
		print("Opps !!!!!!! You Entered Wrong Option");
		break;
}
?>
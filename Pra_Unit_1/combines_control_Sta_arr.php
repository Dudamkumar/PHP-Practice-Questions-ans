<?php


$student=array("xyz"=>99,"ppe"=>98,"fdf"=>40);
foreach ($student as $key => $value) {
	if($value>40){
		echo "pass"."<br>";
	}
	else {
		echo "fail";
	}
}
?>
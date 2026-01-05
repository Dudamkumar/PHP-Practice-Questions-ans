<?php
function isEven($num):bool{
	if($num%2==0){
		return true;
	}
	else{
		return false;
	}
}
$ans=isEven(10);
echo (String)$ans;
?>
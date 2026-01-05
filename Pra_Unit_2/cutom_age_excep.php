<?php

class userexp extends Exception{

}
function age($age){
	if($age<0 || $age >120){
		throw new userexp("Invalid age");
	}
	else{
		echo "Valid age";
	}
}
try{
	age(-121);

}
catch(userexp $e){
	echo $e;
}
?>
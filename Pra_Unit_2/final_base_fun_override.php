<?php
class Base{
	final function display(){
		echo "This is the Base class<br>";
	}
}
class Derived extends Base{
	function display(){
		echo "This is the Derived class<br>";
	}
}
$Derived = new Derived();
$Derived->display();
?>
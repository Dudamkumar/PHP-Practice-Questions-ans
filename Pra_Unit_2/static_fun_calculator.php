<?php

class Calculator{

	public static function add($a,$b){
     echo "Addition is".($a+$b)."<br>";
	}
	public static function multiply($a,$b){
		echo"Multiplication is".($a*$b)."<br>";
	}
	public function display(){
		echo "Non-static Method";
	}
}
Calculator::add(98,99);
Calculator::multiply(99,99);
$obj = new Calculator(); $obj->display();
?>
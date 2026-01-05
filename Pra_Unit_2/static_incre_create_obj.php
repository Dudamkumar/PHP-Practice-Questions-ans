<?php
class employee{
	public static $employeeCount=1;
	function __construct(){

		echo employee::$employeeCount++;
	}
}
$ob1 = new employee();
$ob2 = new employee();
$ob3 = new employee();
$ob4 = new employee();
$ob5 = new employee();
$ob6 = new employee();
$ob7 = new employee();
$ob8 = new employee();
$ob9 = new employee();
?>
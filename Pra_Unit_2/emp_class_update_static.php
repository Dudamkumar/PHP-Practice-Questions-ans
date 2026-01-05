<?php

class Employee{
	public $name;
	public $position;
	public static $companyName="TechSoft";
	function update(){
		//echo Employee ::$companyName="SanchitaSoftTech";

	}
}
//Employee::update();
$ob=new Employee();
$ob->update();
?>
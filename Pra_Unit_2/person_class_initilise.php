<?php
class Person{
	public $name;
	public $age;
	function __construct($name,$age){
		$this->name=$name;
		$this->age=$age;
	}
	function display(){
		echo "Name $this->name"." "."Age $this->age<br>";
	}	
	function __destruct(){
		echo "Deallocated the initilization variables";
	}
}
$obj1 = new Person('xyz',1234);
$obj1->display();
unset($obj1);
?>
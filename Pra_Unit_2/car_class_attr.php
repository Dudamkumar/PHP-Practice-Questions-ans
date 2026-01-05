<?php

class Car{
	public $brand;
	public $model;
	public $year;

	function display()
	{
		echo "Brand  ".$this->brand."Model ".$this->model." Year".$this->year;
	}
}
$c1=new Car();
$c1->brand="TATA";
$c1->model="FHHUD_fdFJ2024";
$c1->year="2021";
$c1->display();
$c2=new Car();
$c2->brand="BMW";
$c2->model="FHHUD_fdFrerd";
$c2->year="343";
$c2->display();

?>
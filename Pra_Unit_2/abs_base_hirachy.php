<?php
abstract class Shape{
	abstract function area();
}

class Circle extends Shape{
	function area(){
		$PI=3.1421;
		$radius=3;
		echo "Area of circle is".($PI*$radius*$radius*$radius)."<br>";
	}
}
class Rectangle extends Shape{
   function area(){
   	$l=2; $b=2;
   	echo "Area of Rectangle is".($l*$b)."<br>";
   }
}
$Circle = new Circle();$Circle->area();
$Rectangle = new Rectangle();$Rectangle->area();
$Shape = new Shape();
?>
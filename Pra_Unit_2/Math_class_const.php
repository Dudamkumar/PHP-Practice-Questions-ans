<?php
class MathConstants{
	public  const PI=3.14159;
	public const E=2.718;

	static  function circleArea($radius){
		echo self::PI*$radius*$radius*$radius;
	}
}

MathConstants::circleArea(3);
?>
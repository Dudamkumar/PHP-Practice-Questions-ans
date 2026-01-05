<?php
class Animal{
	/*Animal class one method and overriding to the two child class*/
	function makeSound(){
		echo "Animal class<br>";
	}
	//Animal class default cons
	function __construct(){
		echo "Animal Class default constructor<br>";
	}
}
/*These two class extends only Animal(i.e Hierachical class)*/
class Dog extends Animal{

	function makeSound(){
     echo "Dog class<br>";
	}
	function __construct(){
	parent::__construct();//like super keyword and this
}
}

class Cat extends Animal{

	function makeSound(){
		echo "Cat class<br>";
	}
	function __construct(){
	parent::__construct();//like super keyword and this
}
}
class Bird extends Animal{
 public function fly(){
 	echo "sparrow flying in the sky";
 }
}
$animal = new Animal();$animal->makeSound();
$Dog = new Dog();$Dog->makeSound();
$Cat = new Cat();$Cat->makeSound();
$Bird= new Bird();$Bird->fly();
?>
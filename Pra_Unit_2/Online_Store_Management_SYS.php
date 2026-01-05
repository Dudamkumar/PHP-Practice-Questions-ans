<?php

abstract class Product {
	public $name;
	public $price;
	abstract function getFinalPrice();
}

class Electronics extends Product{
   public $name="TV";
   public $price=1.00;
   public $warrantyears=2025;
  function getFinalPrice(){
  	  echo "Electronics Shopping !!!!!!!<br>";
  	static $taxRate=1.2;
  	echo "Pname: ".$this->name." Price: ".$this->price." warrantyears :".$this->warrantyears;
  	echo "TaxRate".$taxRate*=$this->price;
  	echo "<br>";
  	try {
  	if($this->price<=0){
  		throw new userexp("Invalid price");
  	}
  } catch (userexp $e) {
  	echo $e->getmessage();
  }
}
  }

class Clothing extends Product{
	public $name="xyz";
   public $price=0;
 public  $size=20.20;
  public $discount=-25;
  public $f;
  function getFinalPrice(){
    try {
    if($this->discount<=0 || $this->price<=0){
      throw new userexp("Invalid discount and price");
    }
  } catch (userexp $e) {
     echo $e->getmessage(); 
  }
  	
  	echo "Clothing Shopping !!!!!!<br>";
  	static $taxRate=3.1;
    $this->f=$this->price-($this->discount/100)*$this->price;
      	echo "Cname: ".$this->name." Price: ".$this->f." Size :".$this->size." discount  ".$this->discount;
  	echo " TaxRate".$taxRate*=$this->price;
  	echo "<br>";
  
}
}
interface Returnable {
	function returnPoliciy();
}
//exception
class userexp extends Exception{

}
$ob = new Electronics();
$ob->getFinalPrice();
$cloth = new Clothing();
$cloth->getFinalPrice();
?>
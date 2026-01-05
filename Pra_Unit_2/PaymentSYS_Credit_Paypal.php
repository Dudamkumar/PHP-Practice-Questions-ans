<?="CreditCardPayment System<br>"?>
<?php
interface Payment{
	public function pay($amount);
    public function processPayment();
	public function refund($amount);
}

class CreditCardPayment implements Payment{
	public $true=0;
    public function pay($amount){
      if($this->true){	
     echo "You are Paid to xyz person$amount<br>";
    // $this->true--;
    }
}
    public function processPayment(){
    	if($this->true){
     echo "Your are credit card withdraw is successfully completed<br>";
     }
     else{

     echo "Your are credit card withdraw is not completed<br>";
     }
    }
    public function refund($amount){
       if($this->true==0){
       echo "You amount refunded within a 2 days $amount!!!!!!<br>";
       }

    }

}
$credit = new CreditCardPayment();
$credit->pay(200000);
$credit->processPayment();
$credit->refund(20000);

?>
<?="======================================================<br>"?>
<?="PayPalPayment System <br>"?>
<?php
class PayPalPayment implements Payment{
	public $true=0;
    public function pay($amount){
      if($this->true){	
     echo "You are Paid to xyz person$amount<br>";
     $this->true--;
    }
}
    public function processPayment(){
    	if($this->true){
     echo "Your are  PayPalPayment  withdraw is successfully completed<br>";
     }
     else{

     echo "Your are PayPalPayment withdraw is not completed<br>";
     }
    }
    public function refund($amount){
       if($this->true==0){
       echo "You amount refunded within a 2 days $amount!!!!!!<br>";
       }

    }
    

}
$paypal = new PayPalPayment();
$paypal->pay(100);
$paypal->processPayment();
$paypal->refund(100);
?>

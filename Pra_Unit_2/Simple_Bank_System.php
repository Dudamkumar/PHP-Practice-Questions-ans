<?="Bank Management System<br>"?>
<?php

class BankAccount{
	private $balance;
	public function deposit($amt){
	$this->balance+=$amt;
	echo "deposit successfully updated !!!!$this->balance<br>";
	}
	public function withdraw($amt){
		if($this->balance>=$amt){
  	 $this->balance-=$amt;
  	 echo "Withdraw is successfully completed !!!! $this->balance<br>";
  	}
  	else{
  		echo "Insufficent funds<br>";
  	}
	}
	public function getBalance():int{
	 return $this->balance;
	}
	public function setBalance($set){
		$this->balance=$set;
	echo "setBalance is setted !!!! $this->balance<br>";
	}
}
$ob = new BankAccount();
$ob->setBalance(1000);
$ob->deposit(50000);
$ob->withdraw(10000);
echo "Current Balance".$ob->getBalance();
?>

<?php


$choice='+';
$n1=99;
$n2=98;
switch ($choice) {
	case '+':
		echo "Addition".($n1+$n2);
		break;
	case '-':
		echo "Substraction".($n1-$n2);
		break;
	case '*':
		echo "Multiplication".($n1*$n2);
		break;
	case '/':
		echo"Division".($n1/$n2);
		break;
	default:
		echo"Opps !!!!! You Entered Wrong Options";
		break;
}
?>
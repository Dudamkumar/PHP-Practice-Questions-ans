<?php
//take the n which performance how many values should 
//take
$n=10;
$t1=0;
$t2=1;
$nextterm=$t1+$t2;
echo "Fibannaci series $t1,$t2,";
for($i=3;$i<=$n;$i++){
	echo "$nextterm,";
	$t1=$t2;
	$t2=$nextterm;
	$nextterm=$t1+$t2;
}
?>
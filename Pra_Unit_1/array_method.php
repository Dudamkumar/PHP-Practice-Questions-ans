<?php
$array=array("n1"=>1,"n2"=>2,"n3"=>3,"n4"=>4);
$array2=array("p1"=>1,"p2"=>2,"p3"=>3,"p4"=>4);
//count the total elements present in the array
$cnt=count($array);
//calculating the sum of array elements
$sum=array_sum($array);
echo "count=".$cnt."<br>";
echo "Sum=".$sum."<br>";
rsort($array);
//deaceding the array elements
echo "rsort is:";
foreach ($array as $key => $value) {
	echo $key." ".$value."<br>";
}

//Two array are merge and stored in new variable 
$an=array_merge($array,$array2);
echo"<pre>";
print_r($an);
echo"<pre/>";
?>
<?php

function callbyref(&$num):int {
		return $num*$num*$num;
}
$ans=10;
echo callbyref($ans)."<br>";
echo $ans;
?>
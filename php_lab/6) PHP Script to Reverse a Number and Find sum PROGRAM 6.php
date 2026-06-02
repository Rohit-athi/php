<?php
$num = 1234;
$rev = strrev($num);
$sum = array_sum(str_split($num));

echo "Reverse: $rev <br>";
echo "Sum of digits: $sum";
?>
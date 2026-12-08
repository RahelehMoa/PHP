<?php

$a = 1;
$b = 2;

$c = 1 ;
$d = '1';

var_dump($a == $b); //determaine same type. both are numbers.

var_dump($c === $d); //determaine types.  number and string are different types.

var_dump($a != $b); //not Equal.

var_dump($a < $b); //more and less > or < numbers.

echo $a <=> $b; //if a = b result 0 if a>b result 1 if a<b result -1.

?>
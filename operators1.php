<?php

$a = 1;
$b = 2;

$c = 5.6;
$d = (int) $c;

$e = "121rm";     //result is number without letters (rm)!
#$e = "rm121";    //result is 0 zero!
$f = (int) $e;


var_dump($a + $b);

var_dump($a - $b);

var_dump($a / $b);

var_dump($a * $b);

var_dump($d);

var_dump($f);

?> 
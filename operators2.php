<?php

$a = 1;
$b = 2;

$c = 5.6;
$d = (int) $c;

$e = "121rm";     #result is number without letters (rm)!
#$e = "rm121";    #result is 0 zero!
$f = (int) $e;

$Plus = 1;
$Plus++;  #plus 1 = 1+1 =2

$r_1 = 10;
$r_2 = 2;  #10/2 = 0 remaining.


var_dump($a + $b);

var_dump($a - $b);

var_dump($a / $b);

var_dump($a * $b);

var_dump($d);

var_dump($f);

var_dump($Plus);

var_dump($r_1 % $r_2);

?> 
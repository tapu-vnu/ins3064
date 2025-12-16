<?php

//$sum = sum(4, 5);
//echo($sum);

function sum($a, $b) {
  return $a + $b;
}

function swap($a, $b) {
  $stemp = $a;
  $a = $b;
  $b = $stemp;

  echo("<br>After swap <br>");
  echo(" Number a is " . $a);
  echo("<br>");
  echo(" Number b is " . $b);
}


$a = 5;
$b = 6;
echo(" Number a is " . $a);
echo("<br>");
echo(" Number b is " . $b);


?>
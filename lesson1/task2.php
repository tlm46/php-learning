<?php
$a = 17;
$b = 5;
$sum = $a + $b;
$min = $a - $b;
$umn = $a * $b;
$del = $a / $b;
$intdel = intdiv($a,$b);
$ost = $a % $b;
$step = $a ** $b;

echo "<p>$a + $b = $sum</p>";
echo "<p>$a - $b = $min</p>";
echo "<p>$a * $b = $umn</p>";
echo "<p>$a / $b = $del</p>";
echo "<p>$a / $b = $intdel</p>";
echo "<p>$a % $b = $ost</p>";
echo "<p>$a ** $b = $step</p>";
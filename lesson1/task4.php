<?php
$word = "programming";
$len = strlen($word);
$let = strtoupper($word);
$flet = $word[0];
$llet = $word[-1];
$rev = strrev($word);
$rep = str_repeat($word . "-", 2);

echo "<p>$len</p>";
echo "<p>$let</p>";
echo "<p>$flet</p>";
echo "<p>$llet</p>";
echo "<p>$rev</p>";
echo "<p>" . $rep . $word . "</p>";
<?php
$numbers = [];

for ($i = 0; $i <= 30; ++$i) {
    $numbers[$i] = $i;
}

foreach ($numbers as $number) {
    if ($number % 3 === 0 && $number % 5 === 0) {
        echo "FizzBuzz<br>";
    } elseif ($number % 3 === 0) {
        echo "Fizz<br>";
    } elseif ($number % 5 === 0) {
        echo "Buzz<br>";
    } else {
        echo "$number<br>";
    }
}
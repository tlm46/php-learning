<?php
$grades = [8, 10, 7, 9, 6, 10, 5];
$sum = 0;
$i = 0;

foreach ($grades as $grade) {
    $sum += $grade;
    $i++;

    $max = $max ?? $grade;
    $min = $min ?? $grade;
    if ($grade > $max) {
        $max = $grade;
    }elseif ($grade < $min) {
        $min = $grade;
    }
}

$average = $sum / $i;

echo "Средний балл: $average<br>";
echo "Максимальный балл: $max<br>";
echo "Минимальный балл: $min<br>";
echo "Сумма всех баллов: $sum<br>";

$arrsum = array_sum($grades);
$arrcount = count($grades);
$arrmax = max($grades);
$arrmin = min($grades);

echo "Средний балл (через функции): " . ($arrsum / $arrcount) . "<br>";
echo "Максимальный балл (через функции): $arrmax<br>";
echo "Минимальный балл (через функции): $arrmin<br>";
echo "Сумма всех баллов (через функции): $arrsum<br>";
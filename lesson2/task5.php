<?php
$students = [
    [
        'name' => 'Иван',
        'group' => 'infa-262',
        'grades' => [8, 10, 10]
    ],
    [
        'name' => 'Мария',
        'group' => 'infa-262',
        'grades' => [9, 6, 10]
    ],
    [
        'name' => 'Алексей',
        'group' => 'infa-262',
        'grades' => [5, 7, 8]
    ]
];

foreach ($students as $student) {
    $sum = array_sum($student['grades']);
    $count = count($student['grades']);
    $average = $sum / $count;

    echo "Имя: " . $student['name'] . "<br>";
    echo "Группа: " . $student['group'] . "<br>";
    if ($average >= 9) {
        echo "Отличник<br>";
    }
    echo "Средний балл: " . $average . "<br><br>";
}
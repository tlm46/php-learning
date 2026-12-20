<?php
$students = [
    $student1 = [
        'name' => 'Иван',
        'age' => 20,
        'grades' => [8, 10, 10]
    ],
    $student2 = [
        'name' => 'Мария',
        'age' => 22,
        'grades' => [9, 6, 10]
    ],
    $student3 = [
        'name' => 'Алексей',
        'age' => 19,
        'grades' => [5, 7, 8]
    ]
];

foreach ($students as $student) {
    $sum = array_sum($student['grades']);
    $count = count($student['grades']);
    $average = $sum / $count;

    echo "Имя: " . $student['name'] . "<br>";
    echo "Возраст: " . $student['age'] . "<br>";
    if ($average >= 9) {
        echo "Отличник<br>";
    }
    echo "Средний балл: " . $average . "<br><br>";
}
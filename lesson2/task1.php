<?php
$score = 60;

if ($score < 0 || $score > 100) {
    echo "Invalid score";
} elseif ($score >= 90) {
    echo "Отлично";
} elseif ($score >= 70 && $score < 90) {
    echo "Хорошо";
} elseif ($score >= 50 && $score < 70) {
    echo "Удовлетворительно";
} elseif ($score < 50) {
    echo "Не сдал";
}
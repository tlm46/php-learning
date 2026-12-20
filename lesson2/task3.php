<?php
$numbers = [
    [],
    []
];

echo "<table border='1'>";
for ($i = 1; $i < 10; $i++) {
    echo "<tr>";
    for ($j = 1; $j < 10; $j++) {
        $numbers[$i][$j] = $i * $j;
        echo "<td>" . $numbers[$i][$j] . "</td>";
    }
    echo "</tr>";
}
echo "</table>";





<?php
$numbers = [
    [],
    []
];

echo "<table border='1'>";
for ($i = 0; $i < 9; $i++) {
    echo "<tr>";
    for ($j = 0; $j < 9; $j++) {
        $numbers[$i][$j] = $i * $j;
        echo "<td>" . $numbers[$i][$j] . "</td>";
    }
    echo "</tr>";
}
echo "</table>";





<?php 

$tabuada = 5;

echo "<table border='1'>";
echo "<tr>
    <th>Multiplicação</th>       
    <th>Resultado</th>    
    </tr>";
for ($i = 0; $i <= 10; $i++) {
    echo "<tr>";
    echo "<td>$tabuada x $i</td>";
    echo "<td>" . ($tabuada * $i) . "</td>";
    echo "</tr>";
}

echo "</table>";

?>
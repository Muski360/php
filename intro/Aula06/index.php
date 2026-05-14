<?php 
$items = ["Maça", "Banana", "Pera", "Goiaba", "Kiwi"];

for ($i = 1; $i <= count($items); $i++) {
    echo "<strong>Item $i. </strong>". $items[$i - 1]. "<br>";
}

if (in_array("Banana", $items)) {
    echo "<br>A banana está em estoque!";
} else {
    echo "<br>Num tem banana!";
}

?>
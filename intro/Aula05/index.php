<?php

//Declaração de variaveis
$custo = 3000;
$vendas = 4500;

//Operações
$lucro = $vendas - $custo;

// Operação if
if ($lucro < 1) {
    echo "Você está no negativo!!";
}
elseif ($lucro >= 1000) {
    echo "Você bateu a meta de lucro, parabéns!";
}
else {
    echo "Você está no lucro!!";
}


?>
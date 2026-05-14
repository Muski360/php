<?php

//Declaração de variaveis
$custo = 3000;
$vendas = 4500;
$estoqueMoletom = 30;
$valorMoletom = 30;

//Operações
$lucro = $vendas - $custo;
$dinheiroMoletom = $estoqueMoletom * $valorMoletom;

//Printar na tela com Concatenação
echo "<strong>O seu lucro esse mês foi $lucro reais.</strong></br></br>";
echo "Você tem ". $estoqueMoletom . " peças de moletom no estoque, e vende cada uma delas por " . $valorMoletom ." reais. Então, quando você vender todas, obterá ".$dinheiroMoletom . " reais.</br></br>";

//Comparação, se retornar 1 é True, se não, não retorna nada.
$verificarLucro = $custo < $vendas;
echo "Você está no lucro?: $verificarLucro";



?>
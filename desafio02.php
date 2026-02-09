<?php

$valor1 = "10";

$valor2 = "5";
 
if (is_numeric($valor1) && is_numeric($valor2)) {
 
    $soma = $valor1 + $valor2;
 
    echo "resultado: $soma";

} else {

    echo "erro: os valores informados nao sao numericos.";

}

?>
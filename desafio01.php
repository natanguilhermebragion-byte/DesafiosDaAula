<?php

$carrinho = [
    ["id" => 1, "nome" => "SSD 512GB", "preco" => 280.00, "quantidade" => 1],
    ["id" => 2, "nome" => "Memória RAM 8GB", "preco" => 150.00, "quantidade" => 2],
    ["id" => 3, "nome" => "Cabo HDMI 2.0", "preco" => 25.00, "quantidade" => 4],
    ["id" => 4, "nome" => "Mouse Gamer", "preco" => 120.00, "quantidade" => 1],
    ["id" => 5, "nome" => "Teclado Mecânico", "preco" => 350.00, "quantidade" => 1],
    ["id" => 6, "nome" => "Fonte 600W", "preco" => 420.00, "quantidade" => 1],
    ["id" => 7, "nome" => "HD Externo 1TB", "preco" => 390.00, "quantidade" => 1],
    ["id" => 8, "nome" => "Headset USB", "preco" => 180.00, "quantidade" => 2],
];

$totalgeral = 0;

echo "resumo do pedido:<br><br>";

foreach ($carrinho as $item) {
    $subtotalitem = $item['preco'] * $item['quantidade'];
    $totalgeral += $subtotalitem;

    echo "produto: " . $item['nome'] . "<br>";
    echo "quantidade: " . $item['quantidade'] . "<br>";
    echo "subtotal: r$ " . number_format($subtotalitem, 2, ',', '.') . "<br>";
    echo "---------------------------<br>";
}

$desconto = 0;
if ($totalgeral > 200) {
    $desconto = $totalgeral * 0.10;
}

$totalfinal = $totalgeral - $desconto;

echo "<br>subtotal da compra: r$ " . number_format($totalgeral, 2, ',', '.') . "<br>";

if ($desconto > 0) {
    echo "desconto aplicado (10%): r$ " . number_format($desconto, 2, ',', '.') . "<br>";
} else {
    echo "desconto aplicado: r$ 0,00<br>";
}

echo "total final a pagar: r$ " . number_format($totalfinal, 2, ',', '.') . "<br>";

?>
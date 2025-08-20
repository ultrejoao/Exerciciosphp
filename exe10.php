<?php
$qtd = (int) readline("Digite a quantidade de maçãs: ");

if ($qtd < 12) {
    $preco = $qtd * 1.30;
} else {
    $preco = $qtd * 1.00;
}

echo "Valor total da compra: R$ " . number_format($preco, 2, ',', '.') . "\n";

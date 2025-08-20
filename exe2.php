<?php
$valor = (float) readline("Digite o valor do produto: ");
$novoValor = $valor * 1.01;

echo "Valor reajustado: R$ " . number_format($novoValor, 2, ',', '.') . "\n";

<?php
$soma = 0;
for ($i = 1; $i <= 10; $i++) {
    $valor = (int) readline("Digite o $iº valor: ");
    $soma += $valor;
}
$media = $soma / 10;

echo "Somatória: $soma\n";
echo "Média: $media\n";

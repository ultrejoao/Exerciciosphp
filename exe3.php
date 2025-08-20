<?php
$base = (float) readline("Digite a base: ");
$altura = (float) readline("Digite a altura: ");

$perimetro = 2 * ($base + $altura);
$area = $base * $altura;
$diagonal = sqrt(pow($base, 2) + pow($altura, 2));

echo "Perímetro: $perimetro\n";
echo "Área: $area\n";
echo "Diagonal: $diagonal\n";

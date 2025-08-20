<?php
$maior = PHP_INT_MIN;
$menor = PHP_INT_MAX;

while (true) {
    $valor = (int) readline("Digite um valor (0 para sair): ");
    if ($valor == 0) break;

    if ($valor > $maior) $maior = $valor;
    if ($valor < $menor) $menor = $valor;
}

if ($maior != PHP_INT_MIN) {
    echo "Maior valor: $maior\n";
    echo "Menor valor: $menor\n";
} else {
    echo "Nenhum valor informado.\n";
}

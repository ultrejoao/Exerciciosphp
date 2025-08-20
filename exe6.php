<?php
$soma = 0;
$cont = 0;

while (true) {
    $valor = (int) readline("Digite um valor (0 para sair): ");
    if ($valor == 0) break;
    $soma += $valor;
    $cont++;
}

if ($cont > 0) {
    $media = $soma / $cont;
    echo "Somatória: $soma\n";
    echo "Média: $media\n";
    echo "Quantidade de valores: $cont\n";
} else {
    echo "Nenhum valor informado.\n";
}

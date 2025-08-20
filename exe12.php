<?php
$anoNasc = (int) readline("Digite o ano de nascimento: ");
$anoAtual = (int) date("Y");

$idade = $anoAtual - $anoNasc;

echo "Idade: $idade anos\n";

if ($idade >= 16) echo "Pode votar.\n";
else echo "Não pode votar.\n";

if ($idade >= 18) echo "Pode tirar CNH.\n";
else echo "Não pode tirar CNH.\n";

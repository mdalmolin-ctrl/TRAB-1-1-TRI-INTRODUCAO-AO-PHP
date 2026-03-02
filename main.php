<?php
// Exercício 01
echo "Olá mundo!";

<?php
// Exercício 02
$n = readline("Digite um número: ");
echo "O número informado foi $n";

<?php
// Exercício 03
$n1 = readline("Digite o primeiro número: ");
$n2 = readline("Digite o segundo número: ");
echo "A soma é: " . ($n1 + $n2);

<?php
// Exercício 04
$n1 = readline("Digite a primeira nota: ");
$n2 = readline("Digite a segunda nota: ");
$n3 = readline("Digite a terceira nota: ");
$n4 = readline("Digite a quarta nota: ");
$media = ($n1 + $n2 + $n3 + $n4) / 4;
echo "A média é: $media";

<?php
// Exercício 05
$metros = readline("Digite o valor em metros: ");
$cm = $metros * 100;
echo "$metros metros equivalem a $cm centímetros";

<?php
// Exercício 06
$raio = readline("Digite o raio do círculo: ");
$area = pi() * pow($raio, 2);
echo "A área do círculo é: $area";

<?php
// Exercício 07
$lado = readline("Digite o lado do quadrado: ");
$area = pow($lado, 2);
echo "A área é: $area\n";
echo "O dobro da área é: " . ($area * 2);

<?php
// Exercício 08
$valorHora = readline("Digite quanto você ganha por hora: ");
$horas = readline("Digite o número de horas trabalhadas no mês: ");
$salario = $valorHora * $horas;
echo "O salário no mês é: R$ $salario";

<?php
// Exercício 09
$valor = readline("Digite o valor inicial em reais: ");
$desconto = readline("Digite o percentual de desconto: ");
$valorFinal = $valor - ($valor * ($desconto / 100));
echo "Valor Inicial: R$ $valor\n";
echo "Percentual de Desconto: $desconto%\n";
echo "Valor Final: R$ $valorFinal";

<?php
// Exercício 10
$raio = readline("Digite o raio do cone: ");
$altura = readline("Digite a altura do cone: ");
$volume = (pi() * pow($raio, 2) * $altura) / 3;
echo "O volume do cone é: $volume";

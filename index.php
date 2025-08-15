<?php
// =======================================================
// QUESTÃO 01
// =======================================================
// Um sistema de climatização registra temperaturas em uma 
// fábrica durante 5 horas consecutivas.
// • Defina 5 variáveis com os valores de temperatura.
// • Exiba cada temperatura na tela.
// • Para cada temperatura:
//   o Se for maior que 30, exiba "Alerta: temperatura alta!".
//   o Se for menor que 15, exiba "Alerta: temperatura baixa!".
//   o Caso contrário, exiba "Temperatura normal."
// • Ao final, exiba a média das temperaturas.

$temperatura1 = 12;
$temperatura2 = 18;
$temperatura3 = 25;
$temperatura4 = 33;
$temperatura5 = 30;

$temperaturas = [$temperatura1, $temperatura2, $temperatura3, $temperatura4, $temperatura5];
$soma = 0;

echo "<h2>Questão 01</h2>";
foreach ($temperaturas as $t) {
    echo "Temperatura: {$t}°C - ";
    if ($t > 30) {
        echo "Alerta: temperatura alta!<br>";
    } elseif ($t < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal.<br>";
    }
    $soma += $t;
}

$media = $soma / count($temperaturas);
echo "Média das temperaturas: {$media}°C<br><br>";


// =======================================================
// QUESTÃO 02
// =======================================================
// Uma escola deseja exibir a tabuada de um número 
// específico e informar se o resultado é par ou ímpar.
// • Defina uma variável com um número inteiro entre 1 e 10.
// • Use um loop para multiplicar esse número por 1 até 10.
// • Para cada resultado, exiba:
//   o O cálculo (Ex: 3 x 4 = 12)
//   o Se o resultado é par ou ímpar.

$numero = 7;

echo "<h2>Questão 02</h2>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "{$numero} x {$i} = {$resultado} - ";
    if ($resultado % 2 == 0) {
        echo "Par<br>";
    } else {
        echo "Ímpar<br>";
    }
}
echo "<br>";


// =======================================================
// QUESTÃO 03
// =======================================================
// Uma loja deseja calcular o valor total de uma compra de 5 
// produtos com preços fixos definidos no código.
// • Defina 5 variáveis com o valor de cada produto.
// • Calcule o total da compra.
// • Se o total for maior que 200, aplique 10% de desconto e exiba também o 
//   valor final com desconto.
// • Caso contrário, exiba apenas o total da compra.

$produto1 = 50;
$produto2 = 30;
$produto3 = 70;
$produto4 = 40;
$produto5 = 25;

$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

echo "<h2>Questão 03</h2>";
if ($total > 200) {
    $desconto = $total * 0.10;
    $totalComDesconto = $total - $desconto;
    echo "Total da compra: R$ {$total}<br>";
    echo "Desconto de 10%: R$ {$desconto}<br>";
    echo "Total com desconto: R$ {$totalComDesconto}<br>";
} else {
    echo "Total da compra: R$ {$total}<br>";
}
echo "<br>";


// =======================================================
// QUESTÃO 04
// =======================================================
// Um grupo de pessoas tem suas idades definidas no 
// código. O objetivo é classificar cada pessoa.
// • Defina 5 variáveis com idades diferentes.
// • Use um loop para verificar cada idade:
//   o Se a idade for menor que 13, exiba "Criança".
//   o Se estiver entre 13 e 19, exiba "Adolescente".
//   o Se estiver entre 20 e 59, exiba "Adulto".
//   o Se for 60 ou mais, exiba "Idoso".
// • Ao final, exiba a quantidade de pessoas em cada categoria.

$idade1 = 10;
$idade2 = 15;
$idade3 = 25;
$idade4 = 60;
$idade5 = 45;

$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];

$qtdCrianca = 0;
$qtdAdolescente = 0;
$qtdAdulto = 0;
$qtdIdoso = 0;

echo "<h2>Questão 04</h2>";
foreach ($idades as $idade) {
    echo "Idade: {$idade} - ";
    if ($idade < 13) {
        echo "Criança<br>";
        $qtdCrianca++;
    } elseif ($idade <= 19) {
        echo "Adolescente<br>";
        $qtdAdolescente++;
    } elseif ($idade <= 59) {
        echo "Adulto<br>";
        $qtdAdulto++;
    } else {
        echo "Idoso<br>";
        $qtdIdoso++;
    }
}

echo "<br>Quantidade de pessoas em cada categoria:<br>";
echo "Crianças: {$qtdCrianca}<br>";
echo "Adolescentes: {$qtdAdolescente}<br>";
echo "Adultos: {$qtdAdulto}<br>";
echo "Idosos: {$qtdIdoso}<br>";

?>

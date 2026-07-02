<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="./style21.css">
</head>

<body>

<h1>Resultado da Multiplicação e:</h1>

<?php
include "conexao21.php";

$num1 =  $_POST['numero1'];
$num2 =  $_POST['numero2'];
$num3 =  $_POST['numero3'];

$resultado = $num1 * $num2*$num3;

$sql = "INSERT INTO multi (numero1, numero2, numero3, resultado)
        VALUES ($num1, $num2, $num3, $resultado)";

if ($conexao->query($sql) === TRUE) {
    echo "O resultado é $resultado";
} else {
    echo "Erro: " . $conexao->error;
}
?>

</body>
</html>
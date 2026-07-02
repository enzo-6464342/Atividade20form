<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>

<h1>Resultado da Soma</h1>

<?php
include "conexao.php";

$num1 = (float) $_POST['numero1'];
$num2 = (float) $_POST['numero2'];

$resultado = $num1 + $num2;

$sql = "INSERT INTO Soma (numero1, numero2, resultado)
        VALUES ($num1, $num2, $resultado)";

if ($conexao->query($sql) === TRUE) {
    echo "O resultado é $resultado";
} else {
    echo "Erro: " . $conexao->error;
}
?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculadora de soma</title>
</head>
<body>
    <h1>calculadora de soma</h1>
    <p>adicione os numeros e clique no botão somar para ver o resultado</p>
    <form action="" method="post">
        <input type="number" name="n1" id="">
        <input type="number" name="n2" id="">
        <input type="submit" value="">
    </form>
      
</body>
</html>

<?php 
$numero1 = $_POST["n1"];
$numero2 = $_POST["n2"];
$soma = $numero1 + $numero2;
echo "<br>A soma é: $soma";
?>
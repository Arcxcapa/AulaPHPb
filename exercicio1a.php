<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (isset($_REQUEST['Enviar'])){
    $nome = $_REQUEST["cliente"];
    $sexo = $_REQUEST["sexo"];
    $valorCompra = $_REQUEST["valorcompra"];
    if ($sexo = "Feminino"){
        $valorDescontado = ($valorCompra/(20/100));
    }   else {
        $valorDescontado = ($valorCompra/(5/100));
    }
    echo "$nome, você é $sexo e o valor da compra, que era $valorCompra, será reduzido para $valorDescontado";
    }
    ?>
</body>
</html>
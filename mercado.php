<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="POST">
        <label>Arroz(5kg) - R$25,00:</label>
        <input type="text" name="arroz"></br>
        <label>Feijão(1kg) - R$8,00:</label>
        <input type="text" name="feijao"></br>
        <label>Leite(1l) - R$4,50:</label>
        <input type="text" name="leite"></br>
        <label>Pão de forma - R$7,00:</label>
        <input type="text" name="pao"></br>
        <label>Manteiga(200g) - R$9,00:</label>
        <input type="text" name="manteiga"></br>
        
        <input type="submit" name="enviar" value="Salvar">
    </form>

    <?php

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $precoArroz = 25 * $_POST['arroz'];
        $precoFeijao = 8 * $_POST['feijao'];
        $precoLeite = 4.50 * $_POST['leite'];
        $precoPao = 7 * $_POST['pao'];
        $precoManteiga = 9 * $_POST['manteiga'];
        $precoTotal = $precoArroz + $precoFeijao + $precoLeite + $precoPao + $precoManteiga;
        if($precoTotal > 50){
            $desconto = $precoTotal / 10;
            $precoTotal = $precoTotal - $desconto;
        }

        echo "Valor total a ser pago: $precoTotal";

        
    }

    ?>
</body>

</html>

<?php
$host = "localhost";
$porta = "5432";
$database = "cadastromercado";
$usuario = "postgres";
$senha = "postgres";

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";
$conexao = new PDO($dsn, $usuario, $senha);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $produto = $_POST['produto'];
    $codigo = $_POST['codigo'];
    $preco = $_POST['preco'];
    $quantidade = $_POST['quantidade'];

    $sql = "INSERT INTO cadastraprodutos (produto, preco, quantidade, codigo) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->execute([$produto, $preco, $quantidade, $codigo]);
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro do Mercado</title>

</head>
<style>
    body {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .formulariojanela {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 5px;
        border: 2px black solid;
        width: 300px;
        height: 270px;
        background-color: lightblue;

    }

    .preencher {
        display: flex;
        flex-direction: column;
        align-items: center;

    }

    .produto,
    .codigo,
    .preco,
    .quantidade {
        margin-top: 20px;
        display: block;
        width: 100%;
        text-align: left;
    }

    .botoes {
        display: flex;
        flex-direction: row;
        align-items: center;
        width: 300px;
        height: 60px;
        background-color: lightblue;
        border: black 2px solid;

    }

    .enviar {
        margin-top: 20px;
        margin-bottom: 10px;
        width: 70px;
        height: 20px;
        background-color: #03fc3d;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-left: 50px;
    }

    .voltar {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 30px;
        margin-top: 20px;
        margin-bottom: 10px;
        width: 70px;
        height: 20px;
        background-color: #5a03fcff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        margin-right: 50px;
        color: black;
        text-decoration: none;
        font: inherit;
        box-shadow: none;
    }
</style>

<body>
    <form class="formulariojanela" id="formulario" method="POST">
        <div class="preencher">
            <label class="produto"> Produto:</label>
            <input type="text" name="produto" />
            <label class="codigo"> Código:</label>
            <input type="text" name="codigo" />
            <label class="preco"> Preço:</label>
            <input type="number" name="preco" />
            <label class="quantidade"> Quantidade:</label>
            <input type="number" name="quantidade" />
        </div>
    </form>
    <div class="botoes">
        <a class="voltar" href="index.html">Voltar</a>
        <button class="enviar" type="submit" form="formulario">Enviar</button>
    </div>
</body>

</html>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>PHP com banco de dados</title>
</head>

<body>

    <main>
        <?php

        if ($_POST['pesquisa'] != "") {
            include_once "../../factory/conexao.php";

            $pesquisa = $_POST['pesquisa'];

            $sql = "SELECT * FROM produto WHERE produto = '$pesquisa'";

            $campos = $conn->query($sql);

            $res = $campos->fetch_array();

            if ($res) {
                echo "<script>alert('Dados Localizados com sucesso')</script>";
            } else {
                echo "<script>
                        alert('Dados Não Localizados')
                        window.location.href = 'cadProduto.php'
                    </script>";
            }

        ?>

            <form action="">
                <label for="">Produto:</label>
                <input type="text" name="" value="<?= $res['produto'] ?>" disabled style=" font-weight: bold; color: red; ba">
                <label for="">Quantidade:</label>
                <input type="text" value="<?= $res['qtde'] ?> " disabled style=" font-weight: bold; color: red ">
                <label for="">Fabricante:</label>
                <input type="text" value="<?= $res['fabricante'] ?> " disabled style=" font-weight: bold; color: red ">
                <label for="">Lote:</label>
                <input type="text" value="<?= $res['lote'] ?>" disabled style=" font-weight: bold; color: red ">
                <a href="excluirProduto.php?id=<?= $res['codigo'] ?>">Excluir</a>
                <a href="areaAlterarProduto.php?id=<?= $res['codigo'] ?>">Alterar</a>
            </form>



        <?php

        } else {

            echo "
                <script>
                    alert('Campo Pesquisa Vazio, Digite um Nome Válido para a pesquisa');
                    window.location.href = 'cadProduto.php'
                </script>
                ";
        }



        ?>

    </main>

</body>

</html>
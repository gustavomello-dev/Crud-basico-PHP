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

        if (!empty($_POST['pesquisa'])) {
            include_once "../../factory/conexao.php";

            $pesquisa = $_POST['pesquisa'];

            $sql = "SELECT * FROM cliente WHERE nome = '$pesquisa'";

            $campos = $conn->query($sql);

            $res = $campos->fetch_array();

            ?>
            <?php  if($res):echo "<script>alert('Dados Localizados com sucesso')</script>";?>

            <form action="">
                <label for="">Nome:</label>
                <input type="text" name="" value="<?= $res['nome'] ?>" disabled style=" font-weight: bold; color: red; ba">
                <label for="">Idade:</label>
                <input type="text" value="<?= $res['idade'] ?> " disabled style=" font-weight: bold; color: red ">
                <label for="">Email:</label>
                <input type="text" value="<?= $res['email'] ?> " disabled style=" font-weight: bold; color: red ">
                <a href="excluirCliente.php?id=<?=$res['id']?>">Excluir</a>
                <a href="areaAlterarCliente.php?id=<?=$res['id']?>">Alterar</a>
            </form>

            <?php else: 
                echo "<script>
                    alert('Dados Não Localizados');
                    window.location.href = '../../index.php';
                </script>";
            ?>

            <?php endif;?>

            <?php

        } else {

            echo "
                <script>
                    alert('Campo Pesquisa Vazio, Digite um Nome Válido para a pesquisa');
                    window.location.href = '../../index.php'
                </script>
                ";

        }



        ?>

    </main>

</body>

</html>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>PHP com banco de dados</title>
</head>

<body>


    <section>
        <form action="pesquisarCliente.php" method="post">
            <label for="">Digite o nome completo</label>
            <input type="text" name="pesquisa" id="">
            <input type="submit" value="Pesquisar">
        </form>
    </section>

    <main>
        <form action="inserirCliente.php" method="post">
            <label for="">Nome:</label>
            <input type="text" name="nome" id="">
            <label for="">Idade:</label>
            <input type="number" name="idade" id="">
            <label for="">Email:</label>
            <input type="text" name="email">
            <input type="submit" value="Gravar">

        </form>
        <button type="button" onclick="window.location.href = '../../index.php'">Voltar a Página Inicial</button>
    </main>

</body>

</html>
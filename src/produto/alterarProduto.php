<?php

include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$produto = $_POST['produto'];
$qtde = $_POST['qtde'];
$fabricante = $_POST['fabricante'];
$lote = $_POST['lote'];
$alterar = "UPDATE produto SET produto = '$produto', qtde = '$qtde', fabricante = '$fabricante', lote = '$lote' WHERE codigo = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Produto Alterado com sucesso')
                window.location.href = 'cadProduto.php'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}

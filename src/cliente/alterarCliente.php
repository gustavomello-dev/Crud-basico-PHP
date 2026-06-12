<?php

include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$alterar = "UPDATE cliente SET nome = '$nome', email = '$email', idade = '$idade' WHERE id = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Cliente Alterado com sucesso')
                window.location.href = 'cadCliente.php'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}

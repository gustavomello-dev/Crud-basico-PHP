<?php

include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$professor = $_POST['produto'];
$materia = $_POST['qtde'];
$curso = $_POST['fabricante'];

$alterar = "UPDATE professor SET professor = '$professor', materia = '$materia', curso = '$curso' WHERE id = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Professor Alterado com sucesso')
                window.location.href = ' cadProfessor.php'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}

<?php 

    if($produto = $_POST['produto']!= ""){
        include_once "../../factory/conexao.php";

        $produto = $_POST['produto'] ;
        $qtde = $_POST['qtde'];
        $fabricante = $_POST['fabricante'] ;
        $lote = $_POST['lote'];

        $sql = "INSERT INTO produto (produto,qtde,fabricante,lote) VALUES ('$produto','$qtde','$fabricante', '$lote')";

        $conn->query($sql); 

        echo "
        <script>
            alert('Produto Cadastrado Com Sucesso');
            window.location.href = 'cadProduto.php'
        </script>
        ";

    }else{

            echo "
        <script>
            alert('Campo Produto Vazio, Digite um Produto Válido');
            window.location.href = 'cadProduto.php'
        </script>
        ";

    }

    

?>
<?php 

    if($professor = $_POST['professor']!= ""){
        include_once "../../factory/conexao.php";

        $professor = $_POST['professor'] ;
        $materia = $_POST['materia'] ;
        $curso = $_POST['curso'];

        $sql = "INSERT INTO professor (professor,materia,curso) VALUES ('$professor','$materia','$curso')";

        $conn->query($sql); 

        echo "
        <script>
            alert('Professor Cadastrado Com Sucesso');
            window.location.href = 'cadProfessor.php'
        </script>
        ";

    }else{

            echo "
        <script>
            alert('Campo Produto Vazio, Digite um Professor Válido');
            window.location.href = 'cadProfessor.php'
        </script>
        ";

    }

    

?>
<?php

require_once(__DIR__ . "/../../controller/ArteController.php");

//1- Receber o ID da obra a ser excluída
//1.1- Validar o ID
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    //2- Proceder a exclusão chamando o ArteController
    $arteCont = new ArteController();
    $erro = $arteCont->excluir($id);

    if(! $erro) {
        //3- Redirecionar para a listagem
        header("location: listar.php");  
    } else {
        echo $erro;
        echo "<br><a href='listar.php'>Voltar</a>";
    }
    
    
} else {
    echo "ID da obra não informado!<br>";
    echo "<a href='listar.php'>Voltar</a>";
}

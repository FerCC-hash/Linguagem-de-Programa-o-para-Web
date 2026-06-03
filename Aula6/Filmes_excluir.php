<?php
require_once("util/Conexao.php");
require_once("dao/FilmeDAO.php");

$id = 0;
if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

if($id > 0) {
    $conexao = Conexao::getConexao();
    $filmeDAO = new FilmeDAO($conexao);
    
    if($filmeDAO->excluir($id)) {
        header("location: filmes.php");
        exit();
    }
}

header("location: filmes.php");
exit();
?>